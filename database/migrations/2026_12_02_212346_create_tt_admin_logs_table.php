<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tt_admin_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id', 24)->nullable()->index();
            $table->string('user_name', 30)->nullable();
            $table->enum('action', ['create', 'update', 'delete', 'login', 'logout'])->index();
            $table->string('target_type', 50)->nullable()->index();
            $table->string('target_id', 50)->nullable();
            $table->string('description', 255);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tt_admin_logs');
    }
};