<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('gerbang_id')->constrained('gerbang')->cascadeOnDelete();
            $table->date('tanggal');
            $table->dateTime('waktu');
            $table->string('jenis')->default('masuk'); // masuk | pulang
            $table->string('status')->default('hadir'); // hadir | terlambat
            $table->timestamps();

            $table->index(['tanggal', 'jenis']);
            $table->index(['siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
