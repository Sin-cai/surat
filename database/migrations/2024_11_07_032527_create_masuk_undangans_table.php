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
        Schema::create('masuk_undangans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->nullable();
            $table->string('jenis_undangan'); 
            $table->string('lampiran');
            $table->text('ditujukan_untuk');
            $table->date('tanggal_acara');
            $table->time('waktu_acara');
            $table->text('agenda');
            $table->text('tempat');
            $table->string('pengesah');
            $table->string('file_surat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masuk_undangans');
    }
};
