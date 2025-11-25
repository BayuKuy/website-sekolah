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
    Schema::create('profil_sekolahs', function (Blueprint $table) {
        $table->id();
        $table->string('nama_sekolah')->nullable();
        $table->longText('deskripsi')->nullable();
        $table->longText('visi')->nullable();
        $table->longText('misi')->nullable();   // list bullet manual per baris
        $table->longText('tujuan')->nullable();
        $table->string('telepon')->nullable();
        $table->string('email')->nullable();
        $table->string('alamat')->nullable();
        $table->string('logo')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_sekolahs');
    }
};
