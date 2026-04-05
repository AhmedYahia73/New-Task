<?php

namespace App\Http\Controllers\api\v1\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\trait\image;

use App\Models\Package;
use App\Models\Curreny;
use App\Models\Order;

class PackageController extends Controller
{
    use image;
    
    public function lists(Request $request){
        $currencies = Curreny::
        select("id", "name")
        ->where("status", 1)
        ->get();

        return response()->json([
            "currencies" => $currencies,
        ]);
    }

    public function view(Request $request){
        $validator = Validator::make($request->all(), [
            'currency_id' => ['required', "exists:currenies,id"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $currency = Curreny::
        where("id", $request->currency_id)
        ->first();
        $packages = Package::
        where("status", 1)
        ->get()
        ->map(function($item) use($currency) {
            $currency_name = $currency->name;
            $price = $currency->amount * $item->price_main_currency;
            return [
                "id" => $item->id,
                "name" => $item->name,
                "description" => $item->description,
                "billing_cycle" => $item->billing_cycle,
                "price" => $price,
                "currency_name" => $currency_name,
            ];
        });

        return response()->json([
            "packages" => $packages,
        ]);
    }

    public function make_order(Request $request){
        $validator = Validator::make($request->all(), [
            'currency_id' => ['required', "exists:currenies,id"],
            'package_id' => ['required', "exists:packages,id"],
            "receipt" => ["required", "image"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }
        
        $currency = Curreny::
        where("id", $request->currency_id)
        ->first();
        $package = Package::
        where("id", $request->package_id)
        ->first();
        $arr = [
            "currency_id" => $request->currency_id,
            "package_id" => $request->package_id,
            "user_id" => $request->user()->id,
            "amount" => $currency->amount * $package->price_main_currency,
            "status" => "pending"
        ];
        $arr['receipt'] = $this->upload($request, "receipt", "orders");
        Order::create($arr);

        return response()->json([
            "success" => "You make order success"
        ]);
    }

    public function order_history(Request $request){
        $orders = Order::
        where("user_id", $request->user()->id)
        ->with("package", "currency")
        ->get()
        ->map(function($item){
            return [
                "id" => $item->id,
                "amount" => $item->amount,
                "status" => $item->status, 
                "package" => $item->package?->name,
                "currency" => $item->currency?->name,
                "receipt_url" => $item->receipt_url
            ];
        });

        return response()->json([
            "orders" => $orders
        ]);
    }
}
