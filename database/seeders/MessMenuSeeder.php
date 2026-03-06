<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MessMenu;
use Carbon\Carbon;

class MessMenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            // Today's Menu
            ['day_of_week' => Carbon::today()->format('l'), 'date' => Carbon::today(), 'meal_type' => 'breakfast', 'items' => ['Idli (4 pcs)', 'Sambar', 'Coconut Chutney', 'Vada (2 pcs)', 'Tea/Coffee'], 'price' => 40, 'special_note' => 'Fresh idlis served hot'],
            ['day_of_week' => Carbon::today()->format('l'), 'date' => Carbon::today(), 'meal_type' => 'lunch', 'items' => ['Rice', 'Dal Tadka', 'Paneer Butter Masala', 'Roti (3)', 'Salad', 'Pickle', 'Buttermilk'], 'price' => 80, 'special_note' => null],
            ['day_of_week' => Carbon::today()->format('l'), 'date' => Carbon::today(), 'meal_type' => 'snacks', 'items' => ['Samosa (2 pcs)', 'Chai', 'Biscuits', 'Fruit'], 'price' => 30, 'special_note' => 'Evening snack 4-6 PM'],
            ['day_of_week' => Carbon::today()->format('l'), 'date' => Carbon::today(), 'meal_type' => 'dinner', 'items' => ['Jeera Rice', 'Dal Makhani', 'Mix Veg', 'Roti (3)', 'Raita', 'Kheer'], 'price' => 75, 'special_note' => 'Special Sunday dinner'],
            // Tomorrow's Menu
            ['day_of_week' => Carbon::tomorrow()->format('l'), 'date' => Carbon::tomorrow(), 'meal_type' => 'breakfast', 'items' => ['Paratha (2)', 'Curd', 'Pickle', 'Tea/Coffee', 'Boiled Egg (optional)'], 'price' => 45, 'special_note' => null],
            ['day_of_week' => Carbon::tomorrow()->format('l'), 'date' => Carbon::tomorrow(), 'meal_type' => 'lunch', 'items' => ['Rice', 'Rajma', 'Aloo Gobi', 'Roti (3)', 'Salad', 'Papad', 'Lassi'], 'price' => 80, 'special_note' => null],
            ['day_of_week' => Carbon::tomorrow()->format('l'), 'date' => Carbon::tomorrow(), 'meal_type' => 'snacks', 'items' => ['Bread Pakora', 'Green Chutney', 'Chai', 'Juice'], 'price' => 35, 'special_note' => null],
            ['day_of_week' => Carbon::tomorrow()->format('l'), 'date' => Carbon::tomorrow(), 'meal_type' => 'dinner', 'items' => ['Veg Biryani', 'Raita', 'Salan', 'Papad', 'Ice Cream'], 'price' => 90, 'special_note' => 'Special Biryani Night!'],
            // Day after
            ['day_of_week' => Carbon::today()->addDays(2)->format('l'), 'date' => Carbon::today()->addDays(2), 'meal_type' => 'breakfast', 'items' => ['Poha', 'Jalebi', 'Tea', 'Banana'], 'price' => 40, 'special_note' => null],
            ['day_of_week' => Carbon::today()->addDays(2)->format('l'), 'date' => Carbon::today()->addDays(2), 'meal_type' => 'lunch', 'items' => ['Rice', 'Chole', 'Bhindi Fry', 'Roti (3)', 'Salad', 'Buttermilk'], 'price' => 75, 'special_note' => null],
            ['day_of_week' => Carbon::today()->addDays(2)->format('l'), 'date' => Carbon::today()->addDays(2), 'meal_type' => 'snacks', 'items' => ['Vada Pav', 'Chutney', 'Chai'], 'price' => 25, 'special_note' => null],
            ['day_of_week' => Carbon::today()->addDays(2)->format('l'), 'date' => Carbon::today()->addDays(2), 'meal_type' => 'dinner', 'items' => ['Chapati (4)', 'Palak Paneer', 'Dal', 'Rice', 'Salad', 'Gulab Jamun'], 'price' => 80, 'special_note' => null],
        ];

        foreach ($menus as $menu) {
            MessMenu::create($menu);
        }
    }
}