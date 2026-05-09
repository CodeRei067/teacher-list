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
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('kog');
            $table->string('nama');
            $table->enum('jk', ['Pria', 'Wanita']);
            $table->string('mapel');
            $table->enum('stats', ['Guru Tidak Tetap', 'Guru Tetap Yayasan']);
            $table->bigInteger('nohp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
