<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback_sesis', function (Blueprint $table) {
            $table->id('id_feedback');
            $table->foreignId('id_sesi')
                ->unique()
                ->constrained('sesi_chats', 'id_sesi')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->string('perasaan', 150)->nullable();
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_sesis');
    }
};
