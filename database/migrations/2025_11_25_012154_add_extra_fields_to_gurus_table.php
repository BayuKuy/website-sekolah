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
       Schema::table('gurus', function (Blueprint $table) {
    $table->string('nip')->nullable();
    $table->string('mapel')->nullable();
    $table->string('email')->nullable();
    $table->string('telepon')->nullable();
    $table->longText('pendidikan')->nullable();
    $table->longText('motto')->nullable();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            //
        });
    }
};
