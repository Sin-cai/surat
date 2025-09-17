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
        Schema::create('masuk_ujians', function (Blueprint $table) {
            $table->id();
            $table->string('semester')->nullable();
            $table->string('tahun_awal'); 
            $table->string('tahun_akhir');
            $table->date('tenang_awal')->nullable();
            $table->date('tenang_akhir')->nullable();;
            $table->date('pelaksanaan_awal');
            $table->date('pelaksanaan_akhir');
            $table->date('tgl_pengumpulan');
            $table->time('waktu_pengumpulan');
            $table->date('batas_pengumpulan');
            $table->date('tgl_disahkan');
            $table->string('pengesah'); 
            $table->string('NRP'); 
            $table->string('file_surat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masuk_ujians');
    }
};
