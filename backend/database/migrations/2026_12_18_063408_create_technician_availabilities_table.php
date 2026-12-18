<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technician_availabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('technician_id')
                ->constrained('technician_profiles')
                ->cascadeOnDelete();

            $table->date('available_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->boolean('is_available')->default(true);

            $table->timestamps();

            $table->index(
                ['technician_id', 'available_date', 'is_available'],
                'tech_availability_lookup_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technician_availabilities');
    }
};
