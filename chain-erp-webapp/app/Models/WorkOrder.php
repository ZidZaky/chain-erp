<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;
    protected $fillable = ['wo_number', 'mps_id', 'product_id', 'bom_id', 'qty_target', 'qty_completed', 'start_date', 'end_date', 'status', 'user_started_id', 'user_completed_id', 'notes'];

    public function mps()
    {
        return $this->belongsTo(MasterProductionSchedule::class, 'mps_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function bom()
    {
        return $this->belongsTo(BomHeader::class, 'bom_id');
    }

    public function progress()
    {
        return $this->hasMany(WorkOrderProgress::class);
    }
    public function userStarted()
    {
        return $this->belongsTo(User::class, 'user_started_id');
    }
    public function userCompleted()
    {
        return $this->belongsTo(User::class, 'user_completed_id');
    }
}
