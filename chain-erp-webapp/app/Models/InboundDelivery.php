<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InboundDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'work_order_id',
        'reference_number',
        'reference_type',
        // 'product_id',      
        // 'expected_qty',
        'status',
        'received_date',
    ];

    /**
     * Relasi ke Purchase Order
     * Dibutuhkan untuk menarik detail material dalam satu PO
     */
    public function purchase_order(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    /**
     * Relasi ke Work Order (Produksi)
     */
    public function work_order(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    /**
     * Relasi ke QC Inspections (Per Item)
     * Menggunakan hasMany karena sekarang satu Inbound bisa punya banyak hasil pemeriksaan
     */
    public function qc_inspections(): HasMany
    {
        return $this->hasMany(QcInspection::class);
    }

    /**
     * Tetap pertahankan relasi product jika masih ada data lama
     * atau untuk kiriman single-item non-PO
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
