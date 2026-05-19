<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'rfid_code',
        'name',
        'points',
        'balance',
    ];
}