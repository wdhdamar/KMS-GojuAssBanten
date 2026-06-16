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
        Schema::create('tbl_video', function (Blueprint $table) {
            $table->id('id_video');
            $table->foreignId('id_user')->constrained('tbl_user', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kategori_video')->constrained('tbl_kategori_video', 'id_kategori_video')->cascadeOnDelete();
            $table->string('judul_video', 150);
            $table->text('deskripsi')->nullable();
            $table->string('file_video', 255)->nullable();
            $table->string('tautan_video', 255)->nullable();
            $table->enum('tipe_video', ['file', 'tautan']);
            $table->enum('status_verifikasi', ['belum terverifikasi', 'terverifikasi', 'ditolak'])->default('belum terverifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_video');
    }
};
