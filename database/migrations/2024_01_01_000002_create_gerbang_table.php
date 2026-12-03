<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gerbang', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Gerbang Selatan / Gerbang Utara
            $table->string('kode')->unique(); // SEL / UTR
            $table->string('lokasi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gerbang');
    }
};
