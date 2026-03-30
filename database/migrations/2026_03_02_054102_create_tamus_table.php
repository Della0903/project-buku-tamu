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
        Schema::create('tamus', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->string('nama');
    $table->string('jabatan');
    $table->string('instansi');
    $table->string('no_hp');
    $table->text('tujuan');
    $table->integer('jumlah');
    $table->string('surat_tugas')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamus');
    }
};
