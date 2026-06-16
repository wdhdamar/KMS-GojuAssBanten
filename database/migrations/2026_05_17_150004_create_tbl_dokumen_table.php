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
        Schema::create('tbl_dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->foreignId('id_user')->constrained('tbl_user', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kategori_dokumen')->constrained('tbl_kategori_dokumen', 'id_kategori_dokumen')->cascadeOnDelete();
            $table->string('judul_dokumen', 150);
            $table->text('deskripsi')->nullable();
            $table->string('file_dokumen', 255);
            $table->string('tipe_file', 20);
            $table->integer('ukuran_file');
            $table->enum('status_verifikasi', ['belum terverifikasi', 'terverifikasi', 'ditolak'])->default('belum terverifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_dokumen');
    }
};
