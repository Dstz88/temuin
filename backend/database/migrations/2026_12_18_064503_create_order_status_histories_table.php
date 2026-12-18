
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // Relasi ke pesanan
            $table->foreignId('service_order_id')
                ->constrained('service_orders')
                ->cascadeOnDelete();

            // Status pesanan setelah perubahan
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'scheduled',
                'on_the_way',
                'in_progress',
                'completed',
                'cancelled',
            ]);

            // Catatan perubahan status
            $table->text('note')->nullable();

            // Pengguna yang mengubah status (NULL untuk sistem)
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Waktu perubahan status
            $table->timestamp('created_at')->useCurrent();

            // Index pencarian riwayat pesanan
            $table->index(
                ['service_order_id', 'created_at'],
                'order_history_lookup_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
