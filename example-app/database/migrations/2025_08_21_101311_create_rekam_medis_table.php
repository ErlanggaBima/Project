<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('rekam_medis', function (Blueprint $table) {
        $table->id();
        $table->string('no_rekam_medis')->unique();
        $table->string('nama_pasien');
        $table->integer('umur');
        $table->date('tanggal_kunjungan');
        $table->string('diagnosis');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('rekam-medis');
    }
};