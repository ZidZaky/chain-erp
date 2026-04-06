<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['sku', 'name', 'type', 'unit_id', 'description', 'stock_quantity', 'min_stock', 'purchase_price', 'selling_price'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function stok_rak()
    {
        return $this->hasMany(StokRak::class);
    }

    public function boms()
    {
        return $this->hasMany(BomHeader::class, 'product_id');
    }
}
