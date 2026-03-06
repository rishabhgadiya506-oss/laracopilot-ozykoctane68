<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_type', 'start_time', 'end_time',
        'max_capacity', 'is_active'
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'max_capacity' => 'integer',
        'is_active' => 'boolean'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getTodayBookingsCountAttribute()
    {
        return $this->orders()
            ->whereDate('created_at', today())
            ->whereIn('status', ['pending', 'confirmed', 'ready', 'collected'])
            ->count();
    }

    public function getAvailableSpotsAttribute()
    {
        return max(0, $this->max_capacity - $this->today_bookings_count);
    }

    public function getIsFullAttribute()
    {
        return $this->available_spots <= 0;
    }

    public function getDisplayTimeAttribute()
    {
        return date('h:i A', strtotime($this->start_time)) . ' - ' . date('h:i A', strtotime($this->end_time));
    }
}