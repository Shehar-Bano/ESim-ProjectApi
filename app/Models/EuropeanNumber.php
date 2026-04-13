<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EuropeanNumber extends Model
{
    protected $fillable = [
        'country',
        'number',
        'flag',
    ];
}
