<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();

            // Hubungan dengan pesan masuk
            $table->foreignId('contact_message_id')
                ->unique()
                ->constrained('contact_messages')
                ->cascadeOnDelete();

            // Status tindak lanjut permintaan layanan
            $table->enum('status', [
                'menunggu',
                'disetujui',
                'berjalan',
                'selesai',
                'ditolak'
            ])->default('menunggu');

            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
