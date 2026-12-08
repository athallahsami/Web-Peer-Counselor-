<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_chats', function (Blueprint $table) {
            $table->id('id_sesi');
            $table->foreignId('id_konselor')
                ->nullable()
                ->constrained('peer_counselors', 'id_konselor')
                ->nullOnDelete();
            $table->string('nama_samaran', 50);
            $table->string('session_token', 64)->unique();
            $table->date('tanggal_sesi');
            $table->unsignedSmallInteger('durasi_menit')->default(30);
            $table->enum('status', ['menunggu', 'aktif', 'selesai', 'dirujuk'])->default('menunggu');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_sesi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_chats');
    }
};
