<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique(); // Menambahkan kolom NISN
            $table->string('nama');           // Menambahkan kolom Nama
            $table->string('kelas');          // Menambahkan kolom Kelas
            $table->string('jurusan');        // Menambahkan kolom Jurusan
            $table->text('alamat')->nullable(); // Menambahkan kolom Alamat (boleh kosong)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};