<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'package_id',
        'currency_id',
        "receipt",
        'status',
    ];
    protected $appends = ["receipt_url"];

    public function getReceiptUrlAttribute(){
        if($this->attributes['receipt']){
            return url("storage/" . $this->attributes['receipt']);
        } 
        return null;
    }

    public function user(){
        return $this->belongsTo(User::class, "user_id");
    }

    public function package(){
        return $this->belongsTo(Package::class, "package_id");
    }

    public function currency(){
        return $this->belongsTo(Curreny::class, "currency_id");
    }
}
