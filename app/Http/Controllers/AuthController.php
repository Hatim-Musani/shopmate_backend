<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    function showLogin(){
        return view('auth.login');
    }

    function submitLogin(Request $request){
        // return $request;
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return self::response('error', 'Validation failed!',$validator->errors(),400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return self::response('error', 'User account not found.',[],401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return self::response('error', 'Password is incorrect.',[],401);
        }

        if($user->is_active == 0){
            return self::response('error', 'Your account is not active, please contact admin.',[],401);
        }

        if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
            return self::response('ok', 'You have logged in successfully.',[],200,route('dashboard'));
        }else{
            return self::response('error', 'Email or password incorrect!',$validator->errors(),400);
        }

    }

    function showChangePassword(){
        return view('auth.change_password');
    }

    function submitChangePassword(Request $request){
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|between:8,14',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return self::response('error', 'Validation failed!',$validator->errors(),400);
        }

        $user = User::find(Auth::id());

        if (!$user) {
            return self::response('error', 'User account not found.',[],401);
        }

        if($user->is_active == 0){
            return self::response('error', 'Your account is not active, please contact admin.',[],401);
        }

        if (!Hash::check($request->old_password, $user->password)) {
            return self::response('error', 'Old password is incorrect.',[],400);
        }

        $affectedRows = $user->update(['password' => $request->new_password]);
        if($affectedRows>0){
            return self::response('ok', 'Password changed successfully.',[],200,route('dashboard'));
        }else{
            return self::response('error', 'Password not changed.',[],400);
        }
    }

    function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
}
