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
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->id('id_user');
            $table->foreignId('id_role')->constrained('tbl_role', 'id_role')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('email', 125)->unique();
            $table->string('password', 255);
            $table->string('no_hp', 15)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_akun', ['aktif', 'tidak aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user');
    }
};
