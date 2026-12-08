<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_counselors', function (Blueprint $table) {
            $table->id('id_konselor');
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('kelas', 20)->nullable();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();
            $table->string('foto')->nullable();
            $table->enum('status_aktif', ['online', 'offline', 'sibuk'])->default('offline');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_counselors');
    }
};
