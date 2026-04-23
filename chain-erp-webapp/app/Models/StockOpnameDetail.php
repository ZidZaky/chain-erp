<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpnameDetail extends Model
{
    protected $fillable = [
        'stock_opname_id',
        'rak_id',
        'product_id',
        'system_qty',
        'physical_qty',
        'variance',
        'notes'
    ];

    public function stock_opname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
