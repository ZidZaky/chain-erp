<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProductionSchedule extends Model
{
    use HasFactory;

    protected $fillable = ['mps_code', 'product_id', 'bom_header_id', 'qty_plan', 'target_date', 'status', 'notes'];

    // Relasi ke Produk Jadi
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Relasi ke Resep BOM
    public function bom()
    {
        return $this->belongsTo(BomHeader::class, 'bom_header_id');
    }

    public function workOrder()
    {
        return $this->hasOne(WorkOrder::class, 'mps_id');
    }
}
