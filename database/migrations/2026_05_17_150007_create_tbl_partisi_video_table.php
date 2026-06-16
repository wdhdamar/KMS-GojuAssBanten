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
        Schema::create('tbl_partisi_video', function (Blueprint $table) {
            $table->id('id_partisi');
            $table->foreignId('id_video')->constrained('tbl_video', 'id_video')->cascadeOnDelete();
            $table->string('judul_partisi', 150);
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_partisi_video');
    }
};
