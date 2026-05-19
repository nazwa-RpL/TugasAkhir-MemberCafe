<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'member_id',
        'total',
        'points_used',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}