<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tt_admin_logs', function (Blueprint $table) {
            $table->string('user_name', 60)->nullable()->change();
        });

        Schema::table('tt_pengukurans', function (Blueprint $table) {
            $table->unsignedTinyInteger('umur_bulan')->change();
            $table->decimal('lingkar_kepala', 5, 2)->nullable()->change();
            $table->decimal('lila', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('tt_admin_logs', function (Blueprint $table) {
            $table->string('user_name', 30)->nullable()->change();
        });

        Schema::table('tt_pengukurans', function (Blueprint $table) {
            $table->tinyInteger('umur_bulan')->change();
            $table->double('lingkar_kepala')->nullable()->change();
            $table->double('lila')->nullable()->change();
        });
    }
};