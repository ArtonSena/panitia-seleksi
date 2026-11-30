<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jabatans = [
            'ANGGOTA DEWAN PENGAWAS PERUSAHAAN UMUM DAERAH TRANSPORTASI PAKUAN KOTA BOGOR PERIODE 2027-2031',
            'Direktur Administrasi dan Keuangan Perusahaan Umum Daerah Tirta Pakuan Kota Bogor Periode 2026 – 2031',
            'DIREKTUR ADMINISTRASI DAN KEUANGAN PERUSAHAAN UMUM DAERAH TIRTA PAKUAN KOTA BOGOR PERIODE 2027 – 2032',
            'Direktur Operasional Perusahaan Umum Daerah Tirta Pakuan Kota Bogor Periode 2026 – 2031',
            'Direktur Pelayanan dan Bisnis Perusahaan Umum Daerah Tirta Pakuan Kota Bogor Periode 2026 – 2031',
            'DIREKTUR PERUSAHAAN UMUM DAERAH TRANSPORTASI PAKUAN KOTA BOGOR PERIODE 2027-2032',
            'Ketua Dewan Pengawas Independen Perusahaan Umum Daerah Bank Perkreditan Rakyat Bank Kota Bogor Periode 2026 - 2030',
        ];

        foreach ($jabatans as $nama) {
            Jabatan::updateOrCreate(
                ['nama' => $nama],
                ['is_active' => true]
            );
        }
    }
}

