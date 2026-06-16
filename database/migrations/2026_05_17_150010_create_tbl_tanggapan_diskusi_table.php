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
        Schema::create('tbl_tanggapan_diskusi', function (Blueprint $table) {
            $table->id('id_tanggapan');
            $table->foreignId('id_forum')->constrained('tbl_forum_diskusi', 'id_forum')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('tbl_user', 'id_user')->cascadeOnDelete();
            $table->text('isi_tanggapan');
            $table->enum('status_verifikasi', ['belum terverifikasi', 'terverifikasi', 'ditolak'])->default('belum terverifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_tanggapan_diskusi');
    }
};
