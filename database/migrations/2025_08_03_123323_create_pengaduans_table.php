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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('tgl_pengaduan')->useCurrent();
            $table->unsignedBigInteger('pelapor_id');
            $table->foreign('pelapor_id')->references('id')->on('users');
            $table->text('isi_laporan');
            $table->string('foto')->nullable();
            $table->enum('status',['selesai','gagal','proses'])->default('proses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
