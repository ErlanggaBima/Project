<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('surat_keterangan', function (Blueprint $table) {
        $table->id();
        $table->string('no_surat')->unique();
        $table->string('nama_pasien');
        $table->integer('umur');
        $table->text('alamat');
        $table->text('isi_surat');
        $table->date('tanggal');
        $table->timestamps();
    });
}
};