<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MessMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week', 'date', 'meal_type',
        'items', 'price', 'is_available', 'special_note'
    ];

    protected $casts = [
        'items' => 'array',
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'date' => 'date'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeToday($query)
    {
        return $query->where('date', today());
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function getMealTypeColorAttribute()
    {
        return match($this->meal_type) {
            'breakfast' => 'yellow',
            'lunch' => 'green',
            'snacks' => 'orange',
            'dinner' => 'blue',
            default => 'gray'
        };
    }
}