<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\RegisterRequest;
use App\Mail\CommonMail;
use App\Models\User;
use App\Models\UserSMSLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public $otp_valid_time;
    public $resend_otp_time;

    public function __construct()
    {
        $this->otp_valid_time = config('app.OTP_VALID_TIME');
        $this->resend_otp_time = config('app.RESEND_OTP_TIME');
    }

    function login(Request $request){
        $validateUser = Validator::make(
            $request->all(),
            [
                'username' => 'required',
                'password' => 'required',
            ]
        );

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validateUser->errors()->first()
            ],400);
        }

        $user = User::where('email', $request->username)
        ->orWhere('mobile_no', $request->username)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'account not found.',
            ], 401);
        }

        // If username exists, check if the password is correct
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Password is incorrect.',
            ], 401);
        }

        if($user->is_active == 0){
            return response()->json([
                'status' => false,
                'message' => 'Your account is not active, please verify first.',
            ], 401);
        }

        if($user->is_suspend == 1){
            return response()->json([
                'status' => false,
                'message' => 'Your account is suspended, please contact admin.',
            ], 401);
        }

        if(Auth::attempt(['email'=> $user->email,'password' => $request->password])){
            return $this->generateLogin($request);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Invalid login credentials.',
            ],401);
        }
    }

    function generateLogin($request,$is_new_user=false){
        $authUser = Auth::user();
        $masterController = new MasterController();
        return response()->json([
            'status' => true,
            'message' => 'Logged in successfully.',
            'user' => array(
                "id" => $authUser->id,
                "role_id" => $authUser->role_id,
                "first_name" => $authUser->first_name,
                "last_name" => $authUser->last_name,
                "mobile_no" => $authUser->mobile_no,
                "email" => $authUser->email,
                "is_new_user" => $is_new_user,
            ),
            'cart_data' => $masterController->get_user_cart($authUser->id),
            'token' => $authUser->createToken('API Token')->plainTextToken,
            'token_type' => 'bearer'
        ],200);
    }

    function send_otp(Request $request){
        $validateUser = Validator::make(
            $request->all(),
            [
                'mobile_no' => 'required|between:8,14'
            ],
            [
                'mobile_no.between' => 'Invalid mobile number.'
            ],
            [
                'mobile_no' => 'mobile number'
            ]
        );

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validateUser->errors()->first()
            ],400);
        }

        $lastOtp = UserSMSLog::where('mobile_no',$request->mobile_no)->orderBy('created_at','desc')->select('otp','mobile_no','created_at','status')->first();

        if ($lastOtp && Carbon::parse($lastOtp->created_at)->addMinutes($this->resend_otp_time) > Carbon::now()) {
            return $this->apiResponse(200,'OTP already sent. Please wait before requesting again.');
        }

        $is_testing_sms = config('app.IS_TESTING_SMS');
        $otp = generateOTP(6,$is_testing_sms);
        $sms_log = sendSMSMessage('login_otp',$request->mobile_no,$otp);

        if($sms_log && $sms_log->status == 'success'){
            $data = [
                'sms_log_id' => $sms_log->id,
                'otp' => $otp,
                'mobile_no' => $request->mobile_no,
                'validFor' => $this->otp_valid_time
            ];
            return $this->apiResponse(200,'OTP send successfully.',$data);
        }else{
            return $this->apiResponse(400,'OTP not send successfully, please try after sometimes.');
        }
    }

    function verify_otp(Request $request){
        $validateUser = Validator::make(
            $request->all(),
            [
                // 'sms_log_id' => 'required',
                'otp' => 'required|min:6|max:6',
                'mobile_no' => 'required|between:8,14',
            ]
        );

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validateUser->errors()->first()
            ],400);
        }

        $log = UserSMSLog::where('mobile_no',$request->mobile_no)->orderBy('created_at','desc')->first();
        if(!empty($log)){
            if($log->is_used == 1){
                return $this->apiResponse(400,'OTP used, please regenerate again.');
            }
            else if ($log && Carbon::now() > Carbon::parse($log->created_at)->addMinutes($this->otp_valid_time)) {
                return $this->apiResponse(400,'OTP expired, please try again.');
            }
            else if($log->otp != $request->otp){
                return $this->apiResponse(400,'OTP mismatched.');
            }
            $is_new_user = false;

            $user = User::where('mobile_no', $request->mobile_no)->first();
            if (!$user) {
                $post_data = [
                    'role_id' => 3,
                    'first_name' => '',
                    'last_name' => '',
                    'email' => null,
                    'mobile_no' => $request->mobile_no,
                    'password' => null,
                    'is_active' => 1,
                    'verification_token' => null
                ];

                $user = User::create($post_data);
                $is_new_user = true;
                $log->update(['is_used'=>1]);
            }
            $log->update(['is_used'=>1]);
            if($user->is_suspend == 1){
                return $this->apiResponse(401,'Your account is suspended, please contact admin.');
            }
            Auth::login($user);
            return $this->generateLogin($request,$is_new_user);
        }else{
            return $this->apiResponse(400,'Details mismatched, please try again.');
        }
    }

    function register(RegisterRequest $request){
        $verification_token = Str::random(64);
        $post_data = [
            'role_id' => 3,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'password' => $request->password,
            'is_active' => 0,
            'verification_token' => $verification_token
        ];

        $user = User::create($post_data);

        if($user){
            $post_data['verifyUrl'] = route('accountVerify',['token'=>$post_data['verification_token']]);
            $subject = 'Welcome to ShopMate! Verify Your Account';
            Mail::to($request->email)->send(new CommonMail('register',$subject,$post_data));
            return response()->json([
                'status' => true,
                'message' => 'Account created and verification mail send to your email successfully.',
            ], 200);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
            ],400);
        }
    }

    function accountVerify($token){
        $user = User::select('id','is_active')->where([
            ['verification_token',$token]
            ])->first();
        if($user){
            if($user->is_active){
                $msg = 'Account already verified.';
            }else{
                $user->update(['is_active'=> 1]);
                $msg = 'Account verified successfully.';
            }
            // return redirect()->to('http://google.com/success');
            return response()->json([
                'status' => true,
                'message' => $msg,
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'User data not found.',
        ],400);
    }
}
