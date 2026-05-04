<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratJalan extends Model
{
    protected $fillable = [
        'sj_number',
        'driver_name',
        'license_plate',
        'delivery_date',
        'status',
        'notes'
    ];

    public function purchaseOrders()
    {
        return $this->belongsToMany(PurchaseOrder::class, 'po_surat_jalan');
    }
}
