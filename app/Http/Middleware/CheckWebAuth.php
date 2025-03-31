<?php

namespace App\Http\Middleware;

use App\Models\RoleModule;
use App\Models\RoleRights;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Symfony\Component\HttpFoundation\Response;

class CheckWebAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if(!$user->is_active){
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account is not active, please contact admin.');
        }
        if(Auth::user()->role_id != 1){
            $target = FacadesRequest::segment(1);
            // dd($target);
            $notCheck = ['common','change-password','logout'];
            if(!empty($target) && !in_array($target,$notCheck)){
                $right = RoleModule::select('id','module_target','is_active')
                ->whereHas('isUserRight',function($q) {
                    $q->select('id','user_id','role_module_id')
                    ->where('user_id',Auth::id());
                })
                ->where('is_active',1)
                ->where('module_target',$target)
                ->get()->toArray();
                if(empty($right)){
                    return redirect()->route('dashboard')->with('error', 'You do not have permission to access this resource.');
                }
            }
        }
        return $next($request);
    }
}
