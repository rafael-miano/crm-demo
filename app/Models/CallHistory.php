<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallHistory extends Model
{
    protected $fillable = [
        'customer_id',
        'agent_name',
        'notes',
        'file_path',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

}
