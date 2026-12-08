<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rujukans', function (Blueprint $table) {
            $table->id('id_rujukan');
            $table->foreignId('id_sesi')
                ->unique()
                ->constrained('sesi_chats', 'id_sesi')
                ->cascadeOnDelete();
            $table->foreignId('id_konselor')
                ->constrained('peer_counselors', 'id_konselor')
                ->cascadeOnDelete();
            $table->string('kategori_masalah', 100)->nullable();
            $table->enum('tingkat_urgensi', ['rendah', 'sedang', 'tinggi']);
            $table->text('alasan_rujukan');
            $table->boolean('persetujuan_siswa')->default(false);
            $table->string('nama_guru_bk', 100);
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
            $table->text('catatan_guru_bk')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rujukans');
    }
};
