<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Spesialis
        Schema::create('spesialis', function (Blueprint $table) {
            $table->id('id_spesialis');
            $table->string('nama_spesialis');
            $table->timestamps();
        });

        // 2. Tabel Utama CRUD: Dokter
        Schema::create('dokter', function (Blueprint $table) {
            $table->id('id_dokter');
            $table->string('nama_dokter');
            $table->string('telepon');
            $table->foreignId('id_spesialis')->constrained('spesialis', 'id_spesialis')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Tabel Akun Dokter (Relasi One-to-One dengan Dokter)
        Schema::create('akun_dokter', function (Blueprint $table) {
            $table->id('id_akun');
            $table->string('username')->unique();
            $table->string('password');
            $table->foreignId('id_dokter')->unique()->constrained('dokter', 'id_dokter')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. Tabel Pasien (Relasi One-to-Many dengan Dokter)
        Schema::create('pasien', function (Blueprint $table) {
            $table->id('id_pasien');
            $table->string('nama_pasien');
            $table->text('keluhan');
            $table->foreignId('id_dokter')->constrained('dokter', 'id_dokter')->onDelete('cascade');
            $table->timestamps();
        });

        // 5. Tabel Obat
        Schema::create('obat', function (Blueprint $table) {
            $table->id('id_obat');
            $table->string('nama_obat');
            $table->timestamps();
        });

        // 6. Tabel Pivot: Rekam Medis Obat (Relasi Many-to-Many Pasien & Obat)
        Schema::create('rekam_medis_obat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pasien')->constrained('pasien', 'id_pasien')->onDelete('cascade');
            $table->foreignId('id_obat')->constrained('obat', 'id_obat')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis_obat');
        Schema::dropIfExists('obat');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('akun_dokter');
        Schema::dropIfExists('dokter');
        Schema::dropIfExists('spesialis');
    }
};

