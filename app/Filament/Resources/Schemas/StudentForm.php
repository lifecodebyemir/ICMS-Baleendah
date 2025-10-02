<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_lengkap')
                    ->required(),
                Select::make('jenis_kelamin')
                    ->options(['Laki-laki' => 'Laki laki', 'Perempuan' => 'Perempuan'])
                    ->required(),
                DatePicker::make('tanggal_lahir'),
                TextInput::make('usia')
                    ->numeric(),
                Select::make('status')
                    ->options([
            'SMP' => 'S m p',
            'SMA/K' => 'S m a/ k',
            'Kuliah' => 'Kuliah',
            'Bekerja' => 'Bekerja',
            'Tidak Ada' => 'Tidak ada',
        ])
                    ->default('Tidak Ada')
                    ->required(),
                TextInput::make('no_hp_pribadi'),
                TextInput::make('nama_wali'),
                TextInput::make('no_hp_wali'),
                Select::make('keaktifan')
                    ->options(['Aktif' => 'Aktif', 'Kurang Aktif' => 'Kurang aktif', 'Tidak Aktif' => 'Tidak aktif'])
                    ->default('Aktif')
                    ->required(),
            ]);
    }
}
