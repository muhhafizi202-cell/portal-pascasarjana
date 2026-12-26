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
    Schema::create('jadwal_seminars', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('slug')->unique();
        $table->enum('jenjang', ['S2', 'S3', 'Umum']);
        $table->string('narasumber');
        $table->date('tanggal');
        $table->time('waktu_mulai');
        $table->time('waktu_selesai')->nullable();
        $table->string('lokasi');
        $table->enum('status', ['Mendatang', 'Selesai'])->default('Mendatang');
        $table->text('deskripsi')->nullable();
        $table->string('poster')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_seminars');
    }
};
