
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technician_services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('technician_id')
                ->constrained('technician_profiles')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();

            $table->decimal('estimated_price', 12, 2);
            $table->decimal('estimated_transport_fee', 12, 2)
                ->default(0);

            $table->unsignedSmallInteger('estimated_duration_minutes')
                ->default(60);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'technician_id',
                'is_active',
                'deleted_at'
            ]);

            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technician_services');
    }
};
