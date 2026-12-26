<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\JadwalSeminar;
use App\Models\Pengumuman;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Program Studi
        ProgramStudi::insert([
            [
                'nama' => 'Magister Ilmu Komputer',
                'slug' => 'magister-ilmu-komputer',
                'jenjang' => 'S2',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Program studi S2 yang fokus pada kecerdasan buatan, rekayasa perangkat lunak, dan sains data.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Magister Manajemen',
                'slug' => 'magister-manajemen',
                'jenjang' => 'S2',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Membentuk pemimpin bisnis strategis dengan wawasan global dan kemampuan analitis yang kuat.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Doktor Ilmu Lingkungan',
                'slug' => 'doktor-ilmu-lingkungan',
                'jenjang' => 'S3',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program doktoral riset untuk solusi keberlanjutan lingkungan dan perubahan iklim.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Data Jadwal Seminar (Modul Khusus)
        JadwalSeminar::insert([
            [
                'judul' => 'Seminar Proposal: Pemanfaatan AI dalam Prediksi Bencana Banjir',
                'slug' => 'seminar-proposal-ai-prediksi-banjir',
                'jenjang' => 'S2',
                'narasumber' => 'Dr. Budi Santoso, M.Kom.',
                'tanggal' => '2026-12-28',
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '11:00:00',
                'lokasi' => 'Ruang Sidang Utama Lt. 2',
                'status' => 'Mendatang',
                'deskripsi' => 'Seminar terbuka bagi mahasiswa S2 Ilmu Komputer dan umum untuk membahas pemodelan machine learning.',
                'poster' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kuliah Umum: Strategi Riset dan Publikasi Jurnal Internasional Bereputasi',
                'slug' => 'kuliah-umum-publikasi-jurnal-internasional',
                'jenjang' => 'Umum',
                'narasumber' => 'Prof. Dr. Siti Aminah',
                'tanggal' => '2027-01-05',
                'waktu_mulai' => '13:30:00',
                'waktu_selesai' => '15:30:00',
                'lokasi' => 'Auditorium Pascasarjana / Zoom',
                'status' => 'Mendatang',
                'deskripsi' => 'Tips dan trik menembus jurnal terindeks Scopus dan Web of Science bagi mahasiswa pascasarjana.',
                'poster' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Ujian Terbuka Disertasi: Model Pengelolaan Lahan Basah Berkelanjutan',
                'slug' => 'ujian-terbuka-disertasi-lahan-basah',
                'jenjang' => 'S3',
                'narasumber' => 'Ir. Ahmad Fauzi, M.Si.',
                'tanggal' => '2026-12-15',
                'waktu_mulai' => '10:00:00',
                'waktu_selesai' => '12:00:00',
                'lokasi' => 'Ruang Promosi Doktor Lt. 3',
                'status' => 'Selesai',
                'deskripsi' => 'Pemaparan hasil penelitian doktoral tentang konservasi lahan basah di Kalimantan Selatan.',
                'poster' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Data Berita
        Berita::insert([
            [
                'judul' => 'Sekolah Pascasarjana Raih Akreditasi Unggul untuk Dua Program Studi',
                'slug' => 'raih-akreditasi-unggul-dua-prodi',
                'isi' => 'Pencapaian membanggakan ini merupakan hasil kerja keras seluruh sivitas akademika dalam meningkatkan mutu riset dan pengajaran.',
                'gambar' => null,
                'tanggal_publish' => '2026-12-20',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pendaftaran Mahasiswa Baru Semester Genap Resmi Dibuka',
                'slug' => 'pendaftaran-mahasiswa-baru-semester-genap',
                'isi' => 'Calon mahasiswa program Magister dan Doktor dapat mulai melakukan pendaftaran secara daring melalui portal resmi.',
                'gambar' => null,
                'tanggal_publish' => '2026-12-22',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Data Pengumuman
        Pengumuman::insert([
            [
                'judul' => 'Jadwal Pengumpulan Berkas Yelisium dan Wisuda Periode Januari',
                'slug' => 'jadwal-pengumpulan-berkas-yudisium-januari',
                'isi' => 'Mahasiswa yang akan mengikuti yudisium diharapkan melengkapi seluruh berkas persyaratan paling lambat 10 Januari 2027.',
                'file_lampiran' => null,
                'tanggal_publish' => '2026-12-21',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5. Data Fasilitas
        Fasilitas::insert([
            [
                'nama' => 'Perpustakaan Digital & Ruang Baca',
                'deskripsi' => 'Dilengkapi akses jurnal internasional serta ruang diskusi yang nyaman bagi mahasiswa pascasarjana.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Laboratorium Riset & Komputasi',
                'deskripsi' => 'Fasilitas komputer spesifikasi tinggi untuk mendukung penelitian mahasiswa S2 dan S3.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}