<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ormawa', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['BEM', 'SENAT', 'HIMA']);
            $table->string('nama_ormawa', 120)->unique();
            $table->text('deskripsi');
            $table->text('visi_misi');
            $table->text('proker');
            $table->text('persyaratan');
            $table->text('divisi_tersedia')->nullable();
            $table->integer('kuota')->default(30);
            $table->date('tanggal_tutup');
            $table->boolean('is_aktif')->default(true);
            $table->string('poster_ormawa')->nullable();
            $table->string('file_template')->nullable();
            $table->string('narahubung', 100);
            $table->enum('status_rekrutmen', ['Buka', 'Tutup'])->default('Buka');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ormawa');
    }
};
