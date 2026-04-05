<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminPackageController extends Controller
{
    public function index()
    {
        $packages = Package::
        get();
        $billing_cycle = ["year", "month"];

        return response()->json([
            "billing_cycle" => $billing_cycle,
            "packages" => $packages,
        ]);
    }
 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'description' => ['sometimes'],
            'trial_days' => ['required', "numeric"],
            'price_main_currency' => ['required', "numeric"],
            'billing_cycle' => ['required', "in:year,month"],
            'status' => ['required', "boolean"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $packageRequest = $validator->validated();
        $package = Package::create($packageRequest);

        return response()->json([
            "package" => $package,
            "success" => true,
            "msg" => "You add data success"
        ]);
    }
 
    public function show(string $id)
    {
        $package = Package::
        select("id", "name", "amount", "main", "status")
        ->findOrFail($id);

        return response()->json([
            "package" => $package
        ]);
    }
 
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['sometimes'],
            'description' => ['sometimes'],
            'trial_days' => ['sometimes', "numeric"],
            'price_main_currency' => ['sometimes', "numeric"],
            'billing_cycle' => ['sometimes', "in:year,month"],
            'status' => ['sometimes', "boolean"],
        ]); 
        if ($validator->fails()) { // if Validate Make Error Return Message Error
            return response()->json([
                'errors' => $validator->errors(),
                "success" => false,
            ],400);
        }

        $packageRequest = $validator->validated();
        $package = Package::
        findOrFail($id);
        $package->update($packageRequest);

        return response()->json([
            "package" => $package,
            "success" => true,
            "msg" => "You update data success"
        ]);
    }
 
    public function destroy(string $id)
    {
        $package = Package::
        where("id", $id)
        ->delete();

        return response()->json([
            "success" => true,
            "msg" => "You delete data success"
        ]);
    }
}
