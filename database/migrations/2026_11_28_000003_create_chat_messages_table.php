<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id('id_message');
            $table->foreignId('id_sesi')
                ->constrained('sesi_chats', 'id_sesi')
                ->cascadeOnDelete();
            $table->enum('tipe_pengirim', ['siswa', 'konselor', 'sistem']);
            $table->unsignedBigInteger('id_pengirim')->nullable();
            $table->text('isi')->nullable();
            $table->string('media_url')->nullable();
            $table->enum('tipe_pesan', ['teks', 'gambar', 'teks_gambar'])->default('teks');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index(['id_sesi', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
