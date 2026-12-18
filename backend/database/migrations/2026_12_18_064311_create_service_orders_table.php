
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();

            // Kode unik pesanan
            $table->string('order_code', 30)->unique();

            // Relasi pelanggan
            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Relasi teknisi
            $table->foreignId('technician_id')
                ->constrained('technician_profiles')
                ->restrictOnDelete();

            // Relasi layanan dan kategori
            $table->foreignId('technician_service_id')
                ->constrained('technician_services')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Snapshot informasi layanan
            $table->string('service_name_snapshot', 150);

            // Informasi perangkat
            $table->string('device_name', 150);
            $table->text('problem_description');
            $table->text('service_address');

            // Jadwal dan durasi servis
            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes');
            $table->dateTime('scheduled_end_at');

            // Informasi biaya
            $table->decimal('estimated_service_fee', 12, 2);
            $table->decimal('estimated_transport_fee', 12, 2)
                ->default(0);

            $table->decimal('approved_final_fee', 12, 2)
                ->nullable();

            // Status pesanan
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'scheduled',
                'on_the_way',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('pending');

            // Batas waktu konfirmasi pesanan
            $table->dateTime('expires_at')->nullable();

            $table->text('customer_note')->nullable();

            $table->timestamps();

            // Index untuk pencarian dan pemeriksaan jadwal
            $table->index(
                ['technician_id', 'status', 'scheduled_at', 'scheduled_end_at'],
                'orders_tech_schedule_idx'
            );

            $table->index(
                ['status', 'expires_at'],
                'orders_status_expiry_idx'
            );

            $table->index(
                ['customer_id', 'status'],
                'orders_customer_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
