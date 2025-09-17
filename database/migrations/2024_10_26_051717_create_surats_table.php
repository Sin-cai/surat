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
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nomor_surat');
            $table->string('fakultas');
            $table->string('hal');
            $table->string('lampiran')->nullable();
            $table->string('yth');
            $table->date('tanggal');
            $table->time('pukul_awal');
            $table->time('pukul_akhir');
            $table->text('agenda');
            $table->string('tempat');
            $table->date('tanggal_buat')->nullable(); // For the exact date
            $table->string('hari_buat', 10)->nullable();
            $table->string('instansi_pengesah');
            $table->text('signature')->nullable();
            $table->string(column: 'pengesah');
            $table->string(column: 'NIP');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
