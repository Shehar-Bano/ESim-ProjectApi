<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhoneNumber extends Model
{
    protected $fillable = [
        'number',
        'country',
        'flag_url',
        'source_url',
        'is_active',
        'last_checked_at',
    ];
}
