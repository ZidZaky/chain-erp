<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomDetail extends Model
{
    use HasFactory;

    protected $fillable = ['bom_header_id', 'material_id', 'quantity'];

    public function bomHeader()
    {
        return $this->belongsTo(BomHeader::class, 'bom_header_id');
    }

    public function material()
    {
        return $this->belongsTo(Product::class, 'material_id');
    }
}
