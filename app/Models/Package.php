<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'description',
        'trial_days',
        'price_main_currency',
        'billing_cycle',
        'status',
    ];
}
