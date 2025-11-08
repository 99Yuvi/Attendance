<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('weekday', 10)->nullable();
            $table->time('in_time')->nullable();
            $table->time('out_time')->nullable();
            $table->decimal('worked_hours', 8, 2)->default(0);
            $table->decimal('extra_hours', 8, 2)->default(0);
            $table->decimal('holiday_hours', 8, 2)->nullable();
            $table->boolean('is_holiday')->default(false);
            $table->string('status', 50);
            $table->timestamps();

            $table->index(['attendance_id', 'date']);
            $table->index('is_holiday');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
