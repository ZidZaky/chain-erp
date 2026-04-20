<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderProgress extends Model
{
    protected $fillable = ['work_order_id', 'user_id', 'qty_reported', 'notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
