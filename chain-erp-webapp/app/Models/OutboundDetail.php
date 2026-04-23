<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutboundDetail extends Model
{
    protected $fillable = ['outbound_delivery_id', 'product_id', 'qty_requested', 'qty_picked'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
