<?php

namespace App\Http\Controllers\api\v1\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{

    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => ['required', "email"],
            'password' => ['required'],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $user = User::
        where('email', $request->email)
        ->first();
        if (empty($user)) {
            return response()->json([
                'errors' => 'This user does not have the ability to login'
            ], 403);
        } 
        if (password_verify($request->input('password'), $user->password)) {
            $user->token = $user->createToken($user->role)->plainTextToken;
            $role = $user->role;
            if($role == "user"){
                $from = $user->from;
                $to = $user->to;
                $trail_days = $user->trail_days;
                $from = $from ? Carbon::parse($user->from) : now();
                $to = $to ? Carbon::parse($user->to) : now();
                $trail_days = !empty($trail_days) ? Carbon::parse($user->to)->addDays($trail_days) 
                : now();
                if(($from > now() || $to <= now()) && $trail_days <= now()){
                    return response()->json([
                        "success" => false,
                        "type" => "expired",
                        'user' => $user,
                        "role" => $role,
                        'token' => $user->token,
                        "errors" => "You must renew your package"
                    ], 200);
                }
                if(($from > now() || $to <= now()) && $trail_days > now()){
                    return response()->json([
                        "success" => true,
                        "type" => "trial",
                        'user' => $user,
                        "role" => $role,
                        'token' => $user->token,
                    ], 200);
                }
            } 
            return response()->json([
                "success" => true,
                "type" => "allow",
                'user' => $user,
                "role" => $role,
                'token' => $user->token,
            ], 200);
        }
        else { 
            return response()->json(['errors'=>'creational not Valid'],403);
        }
    } 
}
