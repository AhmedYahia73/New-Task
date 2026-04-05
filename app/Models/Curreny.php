<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curreny extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'main',
        'status',
    ];
}
