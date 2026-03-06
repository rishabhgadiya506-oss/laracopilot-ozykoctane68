<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'time_slot_id', 'order_number',
        'meal_type', 'pickup_location', 'pickup_details',
        'total_amount', 'status', 'token_code', 'qr_data',
        'special_instructions', 'collected_at'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'collected_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(Str::random(8));
            $order->token_code = strtoupper(Str::random(6));
            $order->qr_data = json_encode([
                'order_number' => $order->order_number,
                'token' => $order->token_code,
                'student_id' => $order->student_id,
                'meal_type' => $order->meal_type
            ]);
        });
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'ready' => 'green',
            'collected' => 'gray',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Payment Pending',
            'confirmed' => 'Confirmed',
            'ready' => 'Ready for Pickup',
            'collected' => 'Collected',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status)
        };
    }
}