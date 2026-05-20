<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $fillable = [
        'document_number',
        'opname_date',
        'status',
        'created_by',
        'approved_by',
        'notes',
        'rejection_notes',
    ];

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
