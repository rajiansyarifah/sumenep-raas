<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            if (!Schema::hasColumn('pesan_masuks', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('id');
                $table->foreign('parent_id')->references('id')->on('pesan_masuks')->onDelete('cascade');
            }
            if (!Schema::hasColumn('pesan_masuks', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('status');
            }
            $table->string('email')->nullable()->change();
            $table->string('subjek')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            if (Schema::hasColumn('pesan_masuks', 'parent_id')) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            }
            if (Schema::hasColumn('pesan_masuks', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
            $table->string('email')->nullable(false)->change();
            $table->string('subjek')->nullable(false)->change();
        });
    }
};

