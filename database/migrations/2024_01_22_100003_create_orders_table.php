<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('time_slot_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->enum('meal_type', ['breakfast', 'lunch', 'snacks', 'dinner']);
            $table->enum('pickup_location', ['mess_hall', 'hostel_floor', 'classroom']);
            $table->string('pickup_details')->nullable();
            $table->decimal('total_amount', 8, 2);
            $table->enum('status', ['pending', 'confirmed', 'ready', 'collected', 'cancelled'])->default('pending');
            $table->string('token_code', 10);
            $table->text('qr_data')->nullable();
            $table->text('special_instructions')->nullable();
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};