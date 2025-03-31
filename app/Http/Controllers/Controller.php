<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected static function response($success, $message, $errors = [], $status = 200,$redirectTo="",$data=[])
    {
        return response()->json(['success' => $success, 'message' => $message, 'errors' => $errors,'data'=>$data,'redirectTo'=>$redirectTo], $status);
    }

    protected static function apiResponse($status, $message,$data=[],$errors = [],$extra=[])
    {
        $resp = [
            'status' => $status == 200?true:false,
            'message' => $message
        ];
        if(!empty($errors)){
            $resp['errors'] = $errors;
        }
        if(!empty($data)){
            $resp['data'] = $data;
        }
        if(!empty($extra)){
            $resp = array_merge($resp,$extra);
        }
        return response($resp,$status);
    }
}
