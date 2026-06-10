<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapel_jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('mata_pelajaran');
            $table->string('jurusan_terkait');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
        
        Schema::create('rekomendasi_jurusans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('jurusan_1')->nullable();
            $table->string('jurusan_2')->nullable();
            $table->string('jurusan_3')->nullable();
            $table->string('jurusan_4')->nullable();
            $table->string('jurusan_5')->nullable();
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel_jurusans');
        Schema::dropIfExists('rekomendasi_jurusans');
    }
};