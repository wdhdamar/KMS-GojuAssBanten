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
        Schema::create('tbl_verifikasi_pengetahuan', function (Blueprint $table) {
            $table->id('id_verifikasi');
            $table->foreignId('id_user')->constrained('tbl_user', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_dokumen')->nullable()->constrained('tbl_dokumen', 'id_dokumen')->cascadeOnDelete();
            $table->foreignId('id_video')->nullable()->constrained('tbl_video', 'id_video')->cascadeOnDelete();
            $table->foreignId('id_tanggapan')->nullable()->constrained('tbl_tanggapan_diskusi', 'id_tanggapan')->cascadeOnDelete();
            $table->dateTime('tanggal_verifikasi');
            $table->text('catatan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_verifikasi_pengetahuan');
    }
};
