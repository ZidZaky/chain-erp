<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutboundDelivery extends Model
{
    protected $fillable = [
        'outbound_number',
        'recipient_name',
        'shipping_address',
        'shipping_date',
        'driver_name',
        'status',
        'user_id',
        'notes'
    ];

    public function details()
    {
        return $this->hasMany(OutboundDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
