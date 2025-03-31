<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSMSLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserProfileController extends Controller
{
    public $otp_valid_time;
    public $resend_otp_time;

    public function __construct()
    {
        $this->otp_valid_time = config('app.OTP_VALID_TIME');
        $this->resend_otp_time = config('app.RESEND_OTP_TIME');
    }

    function index(){
        $user_id = apiUser(true);
        $user = User::select('id','first_name','last_name','mobile_no','email',DB::raw('IFNULL(gender,"") as gender'),DB::raw('IFNULL(DATE_FORMAT(dob,"%d/%m/%Y"),"") as dob'))->find($user_id);
        if(empty($user)){
            return $this->apiResponse(404, 'User data not found.');
        }
        return $this->apiResponse(200, 'User data found.',$user);
    }

    function store(Request $request)
    {
        $user = apiUser();
        $input = array_filter($request->all());

        if (empty($input)) {
            return $this->apiResponse(400, 'Please add at least one detail for update.');
        }

        $rules = [
            'email' => 'email|unique:users,email,' . $user->id,
            'gender' => 'in:male,female,other',
            'dob' => ['date_format:d/m/Y']
        ];

        $filteredRules = array_intersect_key($rules, $input);

        $validator = Validator::make($input, $filteredRules, [], [
            'dob' => 'date of birth',
            'email' => 'email address',
        ]);

        $validator->sometimes('mobile_no', 'required|between:8,14|unique:users,mobile_no,' . $user->id, function ($fields) {
            return !empty($fields->mobile_no);
        });

        $validator->sometimes('otp', 'required|min:4|max:4', function ($fields) use($user) {
            return !empty($fields->mobile_no) && $fields->mobile_no != $user->mobile_no;
        });

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first(),
            ], 400);
        }

        $user_id = apiUser(true);
        $user = User::select('id','first_name','last_name','email','mobile_no','email','gender','dob')->find($user_id);

        if (!$user) {
            return $this->apiResponse(404, 'User not found.');
        }

        $updateData = [
            'first_name' => $request->first_name ?? '',
            'last_name' => $request->last_name ?? '',
            'email' => $request->email ?? '',
            'gender' => $request->gender,
            'dob' => $request->dob
        ];

        $is_change_number = $this->change_mobile($request);
        if($is_change_number['status'] == 1){
            $updateData['mobile_no'] = $request->mobile_no;
        }else if($is_change_number['status'] == 9){
            return $this->apiResponse(400, $is_change_number['error']);
        }

        if (!empty($updateData['dob'])) {
            $updateData['dob'] = date('Y-m-d', strtotime(str_replace('/','-',$updateData['dob'])));
        }
        if ($user->update($updateData)) {
            $user->gender = $user->gender ?? '';
            $user->dob = !empty($user->dob)?date('d-m-Y', strtotime($user->dob)):"";
            return $this->apiResponse(200, 'Profile updated successfully.', $user);
        }

        return $this->apiResponse(400, 'Profile details not updated successfully.');
    }

    function change_mobile($request){
        $user = apiUser();
        if(!empty($request->mobile_no) && $user->mobile_no != $request->mobile_no){
            $log = UserSMSLog::where('mobile_no',$request->mobile_no)->orderBy('created_at','desc')->first();
            if(!empty($log)){
                if ($log && Carbon::now() > Carbon::parse($log->created_at)->addMinutes($this->otp_valid_time)) {
                    $error = 'OTP expired, please try again.';
                }
                else if($log->is_used == 1){
                    $error = 'OTP used, please regenerate again.';
                }
                else if($log->otp != $request->otp){
                    $error = 'OTP mismatched.';
                }else{
                    $log->update(['is_used'=>1]);
                    return [ 'status' => 1 ];
                }
            }else{
                $error = 'Details mismatched, please try again.';
            }
            return [
                'status' => 9,
                'error' => $error
            ];
        }
        return [ 'status' => 0 ];
    }

    function send_otp(Request $request){
        $user = apiUser();
        $validateUser = Validator::make(
            $request->all(),
            [
                'mobile_no' => 'required|between:8,14|unique:users,mobile_no,'.$user->id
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

        if($request->mobile_no == $user->mobile_no){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => 'New mobile number must be different from old one.'
            ],400);
        }

        $lastOtp = UserSMSLog::where('mobile_no',$request->mobile_no)->orderBy('created_at','desc')->select('otp','mobile_no','created_at','status')->first();

        if ($lastOtp && Carbon::parse($lastOtp->created_at)->addMinutes($this->resend_otp_time) > Carbon::now()) {
            return $this->apiResponse(400,'OTP already sent. Please wait before requesting again.');
        }

        $is_testing_sms = config('app.IS_TESTING_SMS');
        $otp = generateOTP(4,$is_testing_sms);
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
}
