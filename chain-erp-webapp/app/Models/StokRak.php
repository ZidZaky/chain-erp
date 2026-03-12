<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokRak extends Model
{
    use HasFactory;

    protected $table = 'stok_rak';

    protected $fillable = [
        'rak_id',
        'product_id',
        'qty',
    ];

    public function rak()
    {
        return $this->belongsTo(Rak::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
