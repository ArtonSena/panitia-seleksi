<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'judul' => 'HASIL SELEKSI ADMINISTRASI CALON DIREKTUR ADMINISTRASI DAN KEUANGAN, DIREKTUR PELAYANAN DAN BISNIS, DIREKTUR OPERASIONAL PERUSAHAAN UMUM DAERAH TIRTA PAKUAN KOTA BOGOR',
                'tahapan' => 'Seleksi Administrasi',
            ],
            [
                'judul' => 'Hasil Seleksi Administrasi Calon Ketua Dewan Pengawas Independen Perusahaan Umum Daerah Bank Perkreditan Rakyat Bank Kota Bogor Periode 2026 - 2030',
                'tahapan' => 'Seleksi Administrasi',
            ],
            [
                'judul' => 'HASIL UJI KELAYAKAN DAN KEPATUTAN (UKK) CALON KETUA DEWAN PENGAWAS INDEPENDEN PERUSAHAAN UMUM DAERAH BANK PERKREDITAN RAKYAT BANK KOTA BOGOR PERIODE 2026-2030',
                'tahapan' => 'Uji Kelayakan dan Kepatutan',
            ],
            [
                'judul' => 'HASIL UJI KELAYAKAN DAN KEPATUTAN SELEKSI CALON DIREKTUR ADMINISTRASI DAN KEUANGAN, DIREKTUR PELAYANAN DAN BISNIS, DIREKTUR OPERASIONAL PERUSAHAAN UMUM DAERAH TIRTA PAKUAN KOTA BOGOR',
                'tahapan' => 'Uji Kelayakan dan Kepatutan',
            ],
            [
                'judul' => 'PERPANJANGAN MASA PENDAFTARAN DAN PERUBAHAN JADWAL SELEKSI CALON KETUA DEWAN PENGAWAS INDEPENDEN PERUSAHAAN UMUM DAERAH BANK PERKREDITAN RAKYAT BANK KOTA BOGOR',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'SELEKSI CALON ANGGOTA DEWAN PENGAWAS PERUSAHAAN UMUM DAERAH TRANSPORTASI PAKUAN KOTA BOGOR PERIODE 2027-2031',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'Seleksi Calon Direktur Administrasi dan Keuangan Perusahaan Umum Daerah Tirta Pakuan Kota Bogor',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'SELEKSI CALON DIREKTUR ADMINISTRASI DAN KEUANGAN PERUSAHAAN UMUM DAERAH TIRTA PAKUAN KOTA BOGOR PERIODE 2027 – 2032',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'Seleksi Calon Direktur Operasional Perusahaan Umum Daerah Tirta Pakuan Kota Bogor',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'Seleksi Calon Direktur Pelayanan dan Bisnis Perusahaan Umum Daerah Tirta Pakuan Kota Bogor',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'SELEKSI CALON DIREKTUR PERUSAHAAN UMUM DAERAH TRANSPORTASI PAKUAN KOTA BOGOR PERIODE 2027-2032',
                'tahapan' => 'Pendaftaran',
            ],
            [
                'judul' => 'Seleksi Calon Ketua Dewan Pengawas Independen Perusahaan Umum Daerah Bank Perkreditan Rakyat Bank Kota Bogor Periode 2026 - 2030',
                'tahapan' => 'Pendaftaran',
            ],
        ];

        foreach ($items as $item) {
            Pengumuman::firstOrCreate(
                ['judul' => $item['judul']],
                [
                    'isi' => $item['judul'],
                    'tahapan' => $item['tahapan'],
                    'is_draft' => true,
                ]
            );
        }
    }
}

