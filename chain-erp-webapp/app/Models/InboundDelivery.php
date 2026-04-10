<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InboundDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id', 
        'work_order_id',
        'reference_number',
        'reference_type',
        'product_id',
        'expected_qty',
        'status',
        'received_date',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function qc_inspection()
    {
        return $this->hasOne(QcInspection::class);
    }
}
