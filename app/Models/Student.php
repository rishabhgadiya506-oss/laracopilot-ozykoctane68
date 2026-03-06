<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'student_id', 'email', 'phone', 'password',
        'hostel_block', 'floor_number', 'room_number',
        'mess_balance', 'profile_photo', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'mess_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
        'password' => 'hashed'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrders()
    {
        return $this->hasMany(Order::class)->whereIn('status', ['pending', 'confirmed', 'ready']);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getFullRoomAttribute()
    {
        return "Block {$this->hostel_block}, Floor {$this->floor_number}, Room {$this->room_number}";
    }
}