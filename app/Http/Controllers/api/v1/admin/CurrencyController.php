<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Curreny;

class CurrencyController extends Controller
{ 
    public function index()
    {
        $currencies = Curreny::
        select("id", "name", "amount", "main", "status")
        ->get();

        return response()->json([
            "currencies" => $currencies
        ]);
    }
 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'amount' => ['required_if:main,false,0', 'numeric', 'min:0'],
            'main' => ['required', "boolean"],
            'status' => ['required', "boolean"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $currencyRequest = $validator->validated();
        if($request->main){
            $currencyRequest['amount'] = 1;
            Curreny::
            where("main", 1)
            ->update([
                "main" => 0
            ]);
        }
        $currency = Curreny::create($currencyRequest);

        return response()->json([
            "currency" => $currency,
            "success" => true,
            "msg" => "You add data success"
        ]);
    }
 
    public function show(string $id)
    {
        $currency = Curreny::
        select("id", "name", "amount", "main", "status")
        ->findOrFail($id);

        return response()->json([
            "currency" => $currency
        ]);
    }
 
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['sometimes'],
            'amount' => ["sometimes", 'numeric', 'min:0'],
            'main' => ['sometimes', "boolean"],
            'status' => ['sometimes', "boolean"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $currency = Curreny::
        findOrFail($id);
        $currencyRequest = $validator->validated();
        if($request->main){
            $currencyRequest['amount'] = 1;
            Curreny::
            where("main", 1)
            ->update([
                "main" => 0
            ]);
        }
        $currency->update($currencyRequest);

        return response()->json([
            "currency" => $currency,
            "success" => true,
            "msg" => "You update data success"
        ]);
    }
 
    public function destroy(string $id)
    {
        $currency = Curreny::
        where("id", $id)
        ->delete();

        return response()->json([
            "success" => true,
            "msg" => "You delete data success"
        ]);
    }
}
