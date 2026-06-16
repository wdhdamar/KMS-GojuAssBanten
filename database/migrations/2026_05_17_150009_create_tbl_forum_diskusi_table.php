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
        Schema::create('tbl_forum_diskusi', function (Blueprint $table) {
            $table->id('id_forum');
            $table->foreignId('id_user')->constrained('tbl_user', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kategori_forum')->constrained('tbl_kategori_forum', 'id_kategori_forum')->cascadeOnDelete();
            $table->string('judul_topik', 150);
            $table->text('isi_topik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_forum_diskusi');
    }
};
