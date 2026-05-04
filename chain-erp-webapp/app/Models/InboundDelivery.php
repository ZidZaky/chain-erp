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
        'surat_jalan_id',
        'work_order_id',
        'reference_number',
        'reference_type',
        'status',
        'received_date',
    ];

    public function surat_jalan(): BelongsTo
    {
        return $this->belongsTo(SuratJalan::class, 'surat_jalan_id');
    }

    public function work_order(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    public function qc_inspections(): HasMany
    {
        return $this->hasMany(QcInspection::class);
    }
}
