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
        Schema::create('kriteria', function (Blueprint $table) {
            $table->string('id_kriteria', 7)->primary();
            $table->string('nama_kriteria', 50);
            $table->string('jenis_kriteria', 10);
        });

        Schema::create('pengguna', function (Blueprint $table) {
            $table->string('id_pengguna', 7)->primary();
            $table->string('email', 100);
            $table->string('username', 50);
            $table->string('password', 255);
            $table->string('role', 10);
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->string('id_fasilitas', 7)->primary();
            $table->string('nama_fasilitas', 50);
        });

        Schema::create('klasifikasi', function (Blueprint $table) {
            $table->string('id_klasifikasi', 7)->primary();
            $table->string('id_kriteria', 7);
            $table->decimal('batas_bawah', total: 12, places: 2);
            $table->decimal('batas_atas', total: 12, places: 2);
            $table->integer('skor');
            $table->string('keterangan', 50);

            $table->foreign('id_kriteria')
                ->references('id_kriteria')
                ->on('kriteria');
        });

        Schema::create('preferensi', function (Blueprint $table) {
            $table->string('id_preferensi', 7)->primary();
            $table->string('id_pengguna', 7);
            $table->date('tanggal_isi');
            $table->text('alamat_pengguna');
            $table->decimal('lat_pengguna', total: 10, places: 7);
            $table->decimal('long_pengguna', total: 10, places: 7);

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna');
        });

        Schema::create('cafe', function (Blueprint $table) {
            $table->string('id_cafe', 7)->primary();
            $table->string('nama_cafe', 100);
            $table->text('alamat_cafe');
            $table->decimal('latitude', total: 10, places: 7);
            $table->decimal('longitude', total: 10, places: 7);
            $table->integer('harga_terendah');
            $table->integer('harga_tertinggi');
            $table->decimal('rating', total: 3, places: 2);
            $table->integer('rata_pengunjung');
            $table->string('foto_cafe', 255);
        });

        Schema::create('preferensi_kriteria', function (Blueprint $table) {
            $table->string('id_preferensi', 7);
            $table->string('id_kriteria', 7);
            $table->integer('skala');
            $table->decimal('bobot', total: 6, places: 4);
            $table->primary(['id_preferensi', 'id_kriteria']);

            $table->foreign('id_preferensi')
                ->references('id_preferensi')
                ->on('preferensi')
                ->cascadeOnDelete();
            $table->foreign('id_kriteria')
                ->references('id_kriteria')
                ->on('kriteria')
                ->cascadeOnDelete();
        });

        Schema::create('preferensi_fasilitas', function (Blueprint $table) {
            $table->string('id_preferensi', 7);
            $table->string('id_fasilitas', 7);
            $table->boolean('status_as_pre');
            $table->primary(['id_preferensi', 'id_fasilitas']);

            $table->foreign('id_preferensi')
                ->references('id_preferensi')
                ->on('preferensi')
                ->cascadeOnDelete();
            $table->foreign('id_fasilitas')
                ->references('id_fasilitas')
                ->on('fasilitas')
                ->cascadeOnDelete();
        });

        Schema::create('cafe_fasilitas', function (Blueprint $table) {
            $table->string('id_cafe', 7);
            $table->string('id_fasilitas', 7);
            $table->boolean('status_fascafe');
            $table->primary(['id_cafe', 'id_fasilitas']);

            $table->foreign('id_cafe')
                ->references('id_cafe')
                ->on('cafe')
                ->cascadeOnDelete();
            $table->foreign('id_fasilitas')
                ->references('id_fasilitas')
                ->on('fasilitas')
                ->cascadeOnDelete();
        });

        Schema::create('hasil_rekomendasi', function (Blueprint $table) {
            $table->string('id_preferensi', 7);
            $table->string('id_cafe', 7);
            $table->decimal('jarak_km', total: 6, places: 2);
            $table->decimal('skor_fasilitas', total: 4, places: 3);
            $table->decimal('skor_akhir', total: 6, places: 4);
            $table->integer('peringkat');
            $table->primary(['id_preferensi', 'id_cafe']);

            $table->foreign('id_preferensi')
                ->references('id_preferensi')
                ->on('preferensi')
                ->cascadeOnDelete();
            $table->foreign('id_cafe')
                ->references('id_cafe')
                ->on('cafe')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasi');
        Schema::dropIfExists('cafe_fasilitas');
        Schema::dropIfExists('preferensi_fasilitas');
        Schema::dropIfExists('preferensi_kriteria');
        Schema::dropIfExists('cafe');
        Schema::dropIfExists('preferensi');
        Schema::dropIfExists('klasifikasi');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('pengguna');
        Schema::dropIfExists('kriteria');
    }
};
