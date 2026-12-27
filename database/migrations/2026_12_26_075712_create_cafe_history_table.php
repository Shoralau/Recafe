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
        Schema::create('cafe_history', function (Blueprint $table) {
            $table->id();
            $table->string('id_cafe', 7)->nullable();
            $table->string('nama_cafe', 100);
            $table->string('aktivitas', 20);
            $table->text('ringkasan');
            $table->string('oleh', 50);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafe_history');
    }
};
