<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $primaryKey = 'order_id';
    protected $perPage = 5;

    protected $fillable = [
        'order_date',
        'table_number',
        'total_amount',
        'payment_method',
        'status',
        'user_id',
    ];

    public function items() { return $this->hasMany(OrderItem::class, 'order_id'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function payments() { return $this->hasMany(Payment::class, 'order_id'); }
}
