<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'shoe_id',
        'customer_name',
        'quantity',
        'total_cost',
        'status',
    ];

    public function shoe()
    {
        return $this->belongsTo(Shoe::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
