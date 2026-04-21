<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    use HasFactory;

    protected $fillable = ['purchase_order_id', 'material_id', 'qty_ordered', 'qty_approved', 'price_per_unit', 'total_price'];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
    public function material()
    {
        return $this->belongsTo(Product::class, 'material_id');
    }
}
