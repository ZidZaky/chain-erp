<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_number',
        'supplier_id',
        'order_date',
        'expected_delivery_date',
        'status',
        'payment_status',
        'total_amount',
        'user_request_id',
        'user_approved_id',
        'notes',
        'revision_note'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function userRequest()
    {
        return $this->belongsTo(User::class, 'user_request_id');
    }
    public function userApproved()
    {
        return $this->belongsTo(User::class, 'user_approved_id');
    }
    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id');
    }

    public function suratJalans()
    {
        return $this->belongsToMany(SuratJalan::class, 'po_surat_jalan');
    }
}
