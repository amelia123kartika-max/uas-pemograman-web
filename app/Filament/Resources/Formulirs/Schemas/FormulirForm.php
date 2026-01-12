<?php

namespace App\Filament\Resources\Formulirs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FormulirForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_ktp')
                    ->required(),
                TextInput::make('nama_lengkap')
                    ->required(),
                Select::make('jenis_kelamin')
                    ->options(['Laki-laki' => 'Laki laki', 'Perempuan' => 'Perempuan'])
                    ->required(),
                TextInput::make('tempat_lahir')
                    ->required(),
                DatePicker::make('tanggal_lahir')
                    ->required(),
                Select::make('status_pernikahan')
                    ->options(['Kawin' => 'Kawin', 'Belum Kawin' => 'Belum kawin', 'Cerai' => 'Cerai'])
                    ->required(),
                TextInput::make('nomor_handphone')
                    ->tel()
                    ->required(),
                TextInput::make('npwp'),
                Select::make('kewarganegaraan')
                ->options([
                    'WNI' => 'WNI',
                    'WNA' => 'WNA',
                ]),
                TextInput::make('kelas')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                Select::make('rt')
                ->options([
                    '10' => '10',
                    '11' => '11',
                    '12' => '12',
                    '13' => '13',
                ]),
               Select::make('rw')
                ->options([
                    '01' => '01',
                    '02' => '02',
                    '03' => '03',
                    '04' => '04',
                ]),
                TextInput::make('kode_pos')
                    ->required(),
                TextInput::make('no_telp_rumah')
                    ->tel(),
                TextInput::make('kelurahan_desa')
                    ->required(),
                TextInput::make('nomor_kartu_keluarga'),
                TextInput::make('status_dalam_keluarga')
                    ->required(),
                TextInput::make('jumlah_anak')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('bank'),
                TextInput::make('nomor_rekening'),
                TextInput::make('nama_pemilik_rekening'),
            ]);
    }
}
