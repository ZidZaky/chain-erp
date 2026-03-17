<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'inbound_delivery_id',
        'qty_pass',
        'qty_reject',
        'notes',
    ];

    // Relasi balik ke Inbound
    public function inbound_delivery()
    {
        return $this->belongsTo(InboundDelivery::class);
    }
}
