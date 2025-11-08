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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('department')->nullable();
            $table->integer('month');
            $table->integer('year');
            $table->date('date_range_start');
            $table->date('date_range_end');
            $table->decimal('total_extra_hours', 8, 2)->default(0);
            $table->timestamps();

            $table->index(['employee_id', 'year', 'month']);
            $table->index('date_range_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
