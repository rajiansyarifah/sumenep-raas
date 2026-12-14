<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            if (!Schema::hasColumn('pesan_masuks', 'balasan')) {
                $table->text('balasan')->nullable()->after('pesan');
            }
            if (!Schema::hasColumn('pesan_masuks', 'balasan_at')) {
                $table->timestamp('balasan_at')->nullable()->after('balasan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            if (Schema::hasColumn('pesan_masuks', 'balasan')) {
                $table->dropColumn('balasan');
            }
            if (Schema::hasColumn('pesan_masuks', 'balasan_at')) {
                $table->dropColumn('balasan_at');
            }
        });
    }
};
