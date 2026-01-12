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
        Schema::create('formulirs', function (Blueprint $table) {
            $table->id();
            
            // Identitas
            $table->string('nomor_ktp', 20)->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('status_pernikahan', ['Kawin', 'Belum Kawin', 'Cerai']);
            $table->string('nomor_handphone', 15);
            $table->string('npwp')->nullable();
            $table->string('kewarganegaraan');
            $table->string('kelas');
            $table->string('email')->unique();

            // Alamat
            $table->text('alamat');
            $table->string('rt', 5);
            $table->string('rw', 5);
            $table->string('kode_pos', 10);
            $table->string('no_telp_rumah')->nullable();
            $table->string('kelurahan_desa');
            $table->string('nomor_kartu_keluarga', 20)->nullable();

            // Tambahan
            $table->string('status_dalam_keluarga');
            $table->unsignedInteger('jumlah_anak')->default(0);
            $table->string('bank')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('nama_pemilik_rekening')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulirs');
    }
};
