<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_balasans', function (Blueprint $table) {
            $table->id('id_template');
            $table->foreignId('id_konselor')
                ->nullable()
                ->constrained('peer_counselors', 'id_konselor')
                ->cascadeOnDelete();
            $table->string('judul', 100);
            $table->text('isi_template');
            $table->string('kategori', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_balasans');
    }
};
