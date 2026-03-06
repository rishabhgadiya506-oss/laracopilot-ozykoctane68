<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TimeSlot;

class TimeSlotSeeder extends Seeder
{
    public function run()
    {
        $slots = [
            // Breakfast
            ['meal_type' => 'breakfast', 'start_time' => '07:00:00', 'end_time' => '07:30:00', 'max_capacity' => 60],
            ['meal_type' => 'breakfast', 'start_time' => '07:30:00', 'end_time' => '08:00:00', 'max_capacity' => 60],
            ['meal_type' => 'breakfast', 'start_time' => '08:00:00', 'end_time' => '08:30:00', 'max_capacity' => 60],
            ['meal_type' => 'breakfast', 'start_time' => '08:30:00', 'end_time' => '09:00:00', 'max_capacity' => 40],
            // Lunch
            ['meal_type' => 'lunch', 'start_time' => '12:00:00', 'end_time' => '12:30:00', 'max_capacity' => 80],
            ['meal_type' => 'lunch', 'start_time' => '12:30:00', 'end_time' => '13:00:00', 'max_capacity' => 80],
            ['meal_type' => 'lunch', 'start_time' => '13:00:00', 'end_time' => '13:30:00', 'max_capacity' => 80],
            ['meal_type' => 'lunch', 'start_time' => '13:30:00', 'end_time' => '14:00:00', 'max_capacity' => 50],
            // Snacks
            ['meal_type' => 'snacks', 'start_time' => '16:00:00', 'end_time' => '16:30:00', 'max_capacity' => 50],
            ['meal_type' => 'snacks', 'start_time' => '16:30:00', 'end_time' => '17:00:00', 'max_capacity' => 50],
            ['meal_type' => 'snacks', 'start_time' => '17:00:00', 'end_time' => '17:30:00', 'max_capacity' => 50],
            // Dinner
            ['meal_type' => 'dinner', 'start_time' => '19:00:00', 'end_time' => '19:30:00', 'max_capacity' => 80],
            ['meal_type' => 'dinner', 'start_time' => '19:30:00', 'end_time' => '20:00:00', 'max_capacity' => 80],
            ['meal_type' => 'dinner', 'start_time' => '20:00:00', 'end_time' => '20:30:00', 'max_capacity' => 80],
            ['meal_type' => 'dinner', 'start_time' => '20:30:00', 'end_time' => '21:00:00', 'max_capacity' => 50],
        ];

        foreach ($slots as $slot) {
            TimeSlot::create(array_merge($slot, ['is_active' => true]));
        }
    }
}