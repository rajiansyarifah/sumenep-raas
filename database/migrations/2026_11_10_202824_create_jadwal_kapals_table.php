
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kapals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kapal');
            $table->string('rute');
            $table->date('tanggal_keberangkatan');
            $table->time('jam_keberangkatan');
            $table->string('status')->default('Terjadwal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kapals');
    }
};
