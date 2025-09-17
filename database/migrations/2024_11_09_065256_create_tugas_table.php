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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat');
            $table->string('surat_nomor');
            $table->string('tahun');
            $table->string('judul');
            $table->string('ketua_peneliti');
            $table->string('tempat');
            $table->date('tgl_awal');
            $table->date('tgl_akhir');
            $table->string('pengesah');
            $table->string('jabatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
