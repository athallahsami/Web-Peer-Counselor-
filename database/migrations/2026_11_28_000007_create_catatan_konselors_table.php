<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_konselors', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->foreignId('id_sesi')
                ->constrained('sesi_chats', 'id_sesi')
                ->cascadeOnDelete();
            $table->foreignId('id_konselor')
                ->constrained('peer_counselors', 'id_konselor')
                ->cascadeOnDelete();
            $table->text('isi_catatan');
            $table->enum('tindak_lanjut', ['tidak_perlu', 'pantau_lagi', 'rujuk_guru_bk'])->default('tidak_perlu');
            $table->timestamps();

            $table->index(['id_sesi', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_konselors');
    }
};
