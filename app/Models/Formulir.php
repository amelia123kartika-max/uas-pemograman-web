<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formulir extends Model
{
    //
    protected $fillable = [
         // Identitas
        'nomor_ktp',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'status_pernikahan',
        'nomor_handphone',
        'npwp',
        'kewarganegaraan',
        'kelas',
        'email',

        // Alamat
        'alamat',
        'rt',
        'rw',
        'kode_pos',
        'no_telp_rumah',
        'kelurahan_desa',
        'nomor_kartu_keluarga',

        // Tambahan
        'status_dalam_keluarga',
        'jumlah_anak',
        'bank',
        'nomor_rekening',
        'nama_pemilik_rekening',
    ];

    // Casting tipe data
    protected $casts = [
        'tanggal_lahir' => 'date',
        'jumlah_anak'   => 'integer',
    ];
}
