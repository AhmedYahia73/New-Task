<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function Symfony\Component\Clock\now;

class OrderController extends Controller
{
    public function view(Request $request){
        $validator = Validator::make($request->all(), [
            'type' => ['required', "in:pending,history"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $orders = Order::
        with("user", "package", "currency");
        if($request->type == "pending"){
            $orders = $orders
            ->where("status", "pending");
        }
        else{
            $orders = $orders
            ->where("status", "!=", "pending");
        }
        $orders = $orders
        ->get()
        ->map(function($item){
            return [
                "id" => $item->id,
                "amount" => $item->amount,
                "status" => $item->status,
                "user" => $item->user?->name,
                "package" => $item->package?->name,
                "currency" => $item->currency?->name,
                "receipt_url" => $item->receipt_url
            ];
        });

        return response()->json([
            "success" => true,
            "orders" => $orders,
        ]);
    }

    public function status(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'status' => ['required', "in:approve,reject"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $order = Order::
        findOrFail($id);
        $order->update([
            "status" => $request->status
        ]);
            $order->load("package");
        if($request->status == "approve"){ 
            if($order->package?->billing_cycle == "year"){
                $to = Carbon::now()->addYear();
            }
            else{
                $to = Carbon::now()->addMonth();
            }
            User::
            where("id", $order->user_id)
            ->update([
                'from' => now(),
                'to' => $to, 
                'package_id' => $order->package_id,
            ]);
        }
        else{ 
            User::
            where("id", $order->user_id)
            ->update([
                'from' => now(), 
                'trail_days' => $order->package?->trial_days ?? 0,
            ]);
        }

        return response()->json([
            "success" => true,
            "msg" => "You update status success",
        ]);
    }
}
