<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    use HasFactory;

    protected $table = 'rak';
    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'lokasi',
        'kapasitas',
        'status',
    ];

    public function stok_rak()
    {
        return $this->hasMany(StokRak::class);
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'stok_rak', 'rak_id', 'product_id')
            ->withPivot('qty')
            ->withTimestamps();
    }
}
