<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Wilayah / Pulau
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wilayah');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('Aktif'); // Aktif / Nonaktif
            $table->timestamps();
        });

        // 2. Pelabuhan
        Schema::create('pelabahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')->constrained('wilayahs')->onDelete('cascade');
            $table->string('nama_pelabuhan');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('Aktif'); // Aktif / Perbaikan / Nonaktif
            $table->timestamps();
        });

        // 3. Lintasan (Rute antar pelabuhan)
        Schema::create('lintasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelabuhan_asal_id')->constrained('pelabahans')->onDelete('cascade');
            $table->foreignId('pelabuhan_tujuan_id')->constrained('pelabahans')->onDelete('cascade');
            $table->string('nama_lintasan');
            $table->string('estimasi_waktu')->nullable();
            $table->string('jarak')->nullable();
            $table->string('status')->default('Aktif'); // Aktif / Ditutup Sementara / Beroperasi Terbatas
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 4. Update tabel armadas (tambah operator/pemilik)
        Schema::table('armadas', function (Blueprint $table) {
            if (!Schema::hasColumn('armadas', 'operator_pemilik')) {
                $table->string('operator_pemilik')->nullable()->after('jenis_kapal');
            }
            if (!Schema::hasColumn('armadas', 'foto')) {
                $table->string('foto')->nullable()->after('keterangan');
            }
        });

        // 5. Pivot Armada & Lintasan (Many-to-Many)
        Schema::create('armada_lintasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('armada_id')->constrained('armadas')->onDelete('cascade');
            $table->foreignId('lintasan_id')->constrained('lintasans')->onDelete('cascade');
            $table->timestamps();
        });

        // 6. Update tabel jadwal_kapals (relasi ke armada dan lintasan, hari operasional, jam kedatangan)
        Schema::table('jadwal_kapals', function (Blueprint $table) {
            if (!Schema::hasColumn('jadwal_kapals', 'armada_id')) {
                $table->foreignId('armada_id')->nullable()->after('id')->constrained('armadas')->nullOnDelete();
            }
            if (!Schema::hasColumn('jadwal_kapals', 'lintasan_id')) {
                $table->foreignId('lintasan_id')->nullable()->after('armada_id')->constrained('lintasans')->nullOnDelete();
            }
            if (!Schema::hasColumn('jadwal_kapals', 'hari_operasional')) {
                $table->string('hari_operasional')->nullable()->after('rute');
            }
            if (!Schema::hasColumn('jadwal_kapals', 'jam_kedatangan')) {
                $table->time('jam_kedatangan')->nullable()->after('jam_keberangkatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kapals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwal_kapals', 'lintasan_id')) {
                $table->dropForeign(['lintasan_id']);
                $table->dropColumn('lintasan_id');
            }
            if (Schema::hasColumn('jadwal_kapals', 'armada_id')) {
                $table->dropForeign(['armada_id']);
                $table->dropColumn('armada_id');
            }
            if (Schema::hasColumn('jadwal_kapals', 'hari_operasional')) {
                $table->dropColumn('hari_operasional');
            }
            if (Schema::hasColumn('jadwal_kapals', 'jam_kedatangan')) {
                $table->dropColumn('jam_kedatangan');
            }
        });

        Schema::dropIfExists('armada_lintasan');

        Schema::table('armadas', function (Blueprint $table) {
            if (Schema::hasColumn('armadas', 'operator_pemilik')) {
                $table->dropColumn('operator_pemilik');
            }
            if (Schema::hasColumn('armadas', 'foto')) {
                $table->dropColumn('foto');
            }
        });

        Schema::dropIfExists('lintasans');
        Schema::dropIfExists('pelabahans');
        Schema::dropIfExists('wilayahs');
    }
};
