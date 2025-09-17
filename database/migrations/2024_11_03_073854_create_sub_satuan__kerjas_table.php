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
        Schema::create('sub_satuan__kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('satuan__kerjas_id'); // Foreign key
            $table->string('kodesslk')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_satuan__kerjas');
    }
};
