<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomHeader extends Model
{
    use HasFactory;

    protected $fillable = ['bom_code', 'product_id', 'notes', 'is_active'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function bomDetails()
    {
        return $this->hasMany(BomDetail::class, 'bom_header_id');
    }
}
