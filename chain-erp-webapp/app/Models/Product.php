<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // PERBAIKAN: Menambahkan kolom qc dan harga ke dalam fillable
    protected $fillable = [
        'sku',
        'qr_token',
        'name',
        'type',
        'unit_id',
        'description',
        'stock_quantity',
        'min_stock',
        'purchase_price',
        'selling_price',
        'qc_image_primary',
        'qc_image_secondary',
        'qc_checklist'
    ];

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

    public function raks()
    {
        return $this->belongsToMany(Rak::class, 'stok_rak', 'product_id', 'rak_id')
            ->withPivot('qty')
            ->withTimestamps();
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'product_supplier');
    }
}
