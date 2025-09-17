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
        Schema::create('pegawaais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id');
            $table->foreignId('satuan__kerjas_id');
            $table->foreignId('sub_satuan__kerjas_id');
            $table->foreignId('f_t_i_s_id')->nullable();
            $table->foreignId('f_e_b_s_id')->nullable();
            $table->timestamps();
    
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('satuan__kerjas_id')->references('id')->on('satuan__kerjas')->onDelete('cascade');
            $table->foreign('sub_satuan__kerjas_id')->references('id')->on('sub_satuan__kerjas')->onDelete('cascade');
            $table->foreign('f_t_i_s_id')->references('id')->on('f_t_i_s')->onDelete('cascade');
            $table->foreign('f_e_b_s_id')->references('id')->on('f_e_b_s')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawaais');
    }
};
