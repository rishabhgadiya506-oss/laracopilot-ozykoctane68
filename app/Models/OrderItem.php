<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'mess_menu_id', 'item_name', 'quantity', 'price'];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(MessMenu::class, 'mess_menu_id');
    }

    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }
}