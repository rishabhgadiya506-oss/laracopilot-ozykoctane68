<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mess_menus', function (Blueprint $table) {
            $table->id();
            $table->string('day_of_week');
            $table->date('date');
            $table->enum('meal_type', ['breakfast', 'lunch', 'snacks', 'dinner']);
            $table->json('items');
            $table->decimal('price', 8, 2)->default(0);
            $table->boolean('is_available')->default(true);
            $table->text('special_note')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mess_menus');
    }
};