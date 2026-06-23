<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Jasa;
use App\Models\Pesanan;
use App\Models\Notifikasi;
use App\Models\Ulasan;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // =====================
        // MAHASISWA DUMMY
        // =====================
        $mahasiswa = [
            [
                'name'     => 'Arya Ramadan',
                'email'    => 'arya@mahasiswa.unigal.ac.id',
                'nim'      => '221100042',
                'fakultas' => 'Teknik',
                'prodi'    => 'Teknik Informatika',
                'semester' => 5,
                'whatsapp' => '+62 812-3456-7890',
                'telegram' => '@arya_ram',
                'bio'      => 'Mahasiswa TI UNIGAL yang suka desain web dan video editing.',
            ],
            [
                'name'     => 'Sinta Permatasari',
                'email'    => 'sinta@mahasiswa.unigal.ac.id',
                'nim'      => '221100055',
                'fakultas' => 'Teknik',
                'prodi'    => 'Teknik Informatika',
                'semester' => 5,
                'whatsapp' => '+62 813-2345-6789',
                'telegram' => '@sinta_design',
                'bio'      => 'Desainer grafis mahasiswa, spesialis logo dan branding.',
            ],
            [
                'name'     => 'Rahmat Wijaya',
                'email'    => 'rahmat@mahasiswa.unigal.ac.id',
                'nim'      => '221100087',
                'fakultas' => 'Teknik',
                'prodi'    => 'Teknik Informatika',
                'semester' => 7,
                'whatsapp' => '+62 814-3456-7890',
                'telegram' => '@rahmat_dev',
                'bio'      => 'Full-stack developer, berpengalaman Laravel dan React.',
            ],
            [
                'name'     => 'Dika Andriana',
                'email'    => 'dika@mahasiswa.unigal.ac.id',
                'nim'      => '221100103',
                'fakultas' => 'FKIP',
                'prodi'    => 'Pendidikan Matematika',
                'semester' => 5,
                'whatsapp' => '+62 815-4567-8901',
                'telegram' => '@dika_math',
                'bio'      => 'Tutor matematika berpengalaman, sabar dan mudah dipahami.',
            ],
            [
                'name'     => 'Fauzi Ramdhani',
                'email'    => 'fauzi@mahasiswa.unigal.ac.id',
                'nim'      => '221100118',
                'fakultas' => 'Teknik',
                'prodi'    => 'Teknik Informatika',
                'semester' => 5,
                'whatsapp' => '+62 816-5678-9012',
                'telegram' => '@fauzi_vid',
                'bio'      => 'Videografer dan editor konten YouTube/Instagram.',
            ],
            [
                'name'     => 'Maya Putri',
                'email'    => 'maya@mahasiswa.unigal.ac.id',
                'nim'      => '221100134',
                'fakultas' => 'Ekonomi',
                'prodi'    => 'Manajemen',
                'semester' => 3,
                'whatsapp' => '+62 817-6789-0123',
                'telegram' => '@maya_biz',
                'bio'      => 'Mahasiswa manajemen, siap bantu urusan bisnis dan administrasi.',
            ],
            [
                'name'     => 'Citra Dewi',
                'email'    => 'citra@mahasiswa.unigal.ac.id',
                'nim'      => '221100156',
                'fakultas' => 'FKIP',
                'prodi'    => 'Pendidikan Bahasa Inggris',
                'semester' => 5,
                'whatsapp' => '+62 818-7890-1234',
                'telegram' => '@citra_eng',
                'bio'      => 'Tutor bahasa Inggris, persiapan TOEFL dan percakapan sehari-hari.',
            ],
            [
                'name'     => 'Budi Santoso',
                'email'    => 'budi@mahasiswa.unigal.ac.id',
                'nim'      => '221100172',
                'fakultas' => 'Teknik',
                'prodi'    => 'Teknik Informatika',
                'semester' => 7,
                'whatsapp' => '+62 819-8901-2345',
                'telegram' => '@budi_it',
                'bio'      => 'IT support dan instalasi software, siap bantu perangkat kamu.',
            ],
        ];

        $userModels = [];
        foreach ($mahasiswa as $data) {
            $userModels[] = User::create(array_merge($data, [
                'password' => Hash::make('password123'),
                'role'     => 'mahasiswa',
                'status'   => 'aktif',
            ]));
        }

        // =====================
        // JASA DUMMY
        // =====================
        $jasaData = [
            [
                'user'          => $userModels[2], // Rahmat
                'judul'         => 'Pembuatan Website Landing Page',
                'kategori'      => 'IT',
                'harga'         => 150000,
                'estimasi_waktu'=> '5 hari',
                'maks_revisi'   => 3,
                'deskripsi'     => 'Jasa pembuatan website landing page profesional menggunakan HTML, CSS, dan JavaScript. Desain modern, responsive, dan SEO-friendly. Cocok untuk portofolio, UMKM, atau profil pribadi.',
                'rating'        => 4.8,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[1], // Sinta
                'judul'         => 'Desain Logo & Brand Identity',
                'kategori'      => 'Desain',
                'harga'         => 80000,
                'estimasi_waktu'=> '3 hari',
                'maks_revisi'   => 3,
                'deskripsi'     => 'Jasa desain logo profesional dengan konsep unik sesuai karakter brand kamu. File diberikan dalam format PNG, JPG, dan SVG. Termasuk panduan warna dan font.',
                'rating'        => 4.9,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[3], // Dika
                'judul'         => 'Les Privat Matematika SMA/Kuliah',
                'kategori'      => 'Edukasi',
                'harga'         => 50000,
                'estimasi_waktu'=> 'Per sesi (90 menit)',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Les privat matematika untuk pelajar SMA dan mahasiswa semester awal. Materi: aljabar, kalkulus, statistika, dan persiapan ujian. Bisa online atau offline di area Ciamis.',
                'rating'        => 4.7,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[4], // Fauzi
                'judul'         => 'Edit Video Konten YouTube/IG',
                'kategori'      => 'Desain',
                'harga'         => 100000,
                'estimasi_waktu'=> '2 hari',
                'maks_revisi'   => 2,
                'deskripsi'     => 'Jasa editing video konten untuk YouTube dan Instagram. Termasuk: color grading, subtitle, musik background, transisi, dan thumbnail. Format output MP4 HD.',
                'rating'        => 4.6,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[0], // Arya
                'judul'         => 'Pembuatan Aplikasi Web Sederhana',
                'kategori'      => 'IT',
                'harga'         => 200000,
                'estimasi_waktu'=> '7 hari',
                'maks_revisi'   => 2,
                'deskripsi'     => 'Jasa pembuatan aplikasi web berbasis Laravel + TailwindCSS. Cocok untuk tugas akhir, sistem informasi sederhana, atau proyek kampus. Termasuk database MySQL dan dokumentasi.',
                'rating'        => 4.5,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[6], // Citra
                'judul'         => 'Les Bahasa Inggris Percakapan & TOEFL',
                'kategori'      => 'Edukasi',
                'harga'         => 70000,
                'estimasi_waktu'=> 'Per sesi (60 menit)',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Bimbingan bahasa Inggris untuk percakapan sehari-hari dan persiapan TOEFL. Metode: conversation practice, reading, dan listening. Tersedia jadwal fleksibel.',
                'rating'        => 4.8,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[7], // Budi
                'judul'         => 'Jasa Install & Setup Software Laptop',
                'kategori'      => 'IT',
                'harga'         => 30000,
                'estimasi_waktu'=> '1 hari',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Jasa instalasi dan setup software laptop: Windows, Office, antivirus, driver, dan aplikasi lainnya. Bisa datang ke lokasi di area kampus UNIGAL.',
                'rating'        => 4.4,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[5], // Maya
                'judul'         => 'Jasa Cetak Tugas & Laporan Murah',
                'kategori'      => 'Lainnya',
                'harga'         => 1500,
                'estimasi_waktu'=> 'Hari yang sama',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Jasa cetak dokumen, tugas, laporan, dan skripsi. Harga Rp1.500/lembar untuk hitam-putih, Rp3.000/lembar untuk berwarna. Penjemputan dan antar ke kos bisa diatur.',
                'rating'        => 4.3,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[2], // Rahmat
                'judul'         => 'Pembuatan Sistem Informasi Akademik',
                'kategori'      => 'IT',
                'harga'         => 350000,
                'estimasi_waktu'=> '14 hari',
                'maks_revisi'   => 2,
                'deskripsi'     => 'Pembuatan sistem informasi akademik sederhana: absensi, nilai, jadwal. Teknologi: Laravel, MySQL, Bootstrap. Cocok untuk tugas akhir atau proyek kampus.',
                'rating'        => 4.7,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[1], // Sinta
                'judul'         => 'Desain Poster & Flyer Event Kampus',
                'kategori'      => 'Desain',
                'harga'         => 45000,
                'estimasi_waktu'=> '1 hari',
                'maks_revisi'   => 3,
                'deskripsi'     => 'Desain poster dan flyer untuk event kampus, seminar, lomba, atau kegiatan organisasi. Desain menarik, modern, dan sesuai tema acara. File siap cetak A3/A4.',
                'rating'        => 4.6,
                'status'        => 'aktif',
            ],
            [
                'user'          => $userModels[0], // Arya
                'judul'         => 'Tutorial Python untuk Pemula',
                'kategori'      => 'IT',
                'harga'         => 60000,
                'estimasi_waktu'=> 'Per sesi (90 menit)',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Belajar Python dari nol: variabel, kondisi, looping, fungsi, hingga proyek sederhana. Cocok untuk mahasiswa yang baru mulai belajar pemrograman.',
                'rating'        => 0,
                'status'        => 'pending',
            ],
            [
                'user'          => $userModels[5], // Maya
                'judul'         => 'Konsultasi Bisnis & Rencana Usaha',
                'kategori'      => 'Bisnis',
                'harga'         => 75000,
                'estimasi_waktu'=> 'Per sesi (60 menit)',
                'maks_revisi'   => 1,
                'deskripsi'     => 'Konsultasi bisnis untuk mahasiswa yang ingin mulai usaha. Meliputi: analisis SWOT, rencana bisnis, strategi pemasaran, dan manajemen keuangan sederhana.',
                'rating'        => 0,
                'status'        => 'pending',
            ],
        ];

        $jasaModels = [];
        foreach ($jasaData as $data) {
            $user = $data['user'];
            unset($data['user']);
            $jasaModels[] = Jasa::create(array_merge($data, [
                'user_id' => $user->id,
            ]));
        }

        // =====================
        // PESANAN DUMMY
        // =====================
        $pesananData = [
            // Arya pesan jasa Sinta (desain logo) — sudah selesai
            [
                'pembeli'  => $userModels[0],
                'jasa'     => $jasaModels[1],
                'status'   => 'selesai',
                'rating'   => 5,
                'komentar' => 'Hasilnya keren banget, sesuai ekspektasi! Proses cepat dan komunikatif.',
            ],
            // Dika pesan jasa Rahmat (website) — sudah selesai
            [
                'pembeli'  => $userModels[3],
                'jasa'     => $jasaModels[0],
                'status'   => 'selesai',
                'rating'   => 5,
                'komentar' => 'Website jadi sangat bagus, Rahmat sangat helpful dan responsive.',
            ],
            // Maya pesan jasa Fauzi (edit video) — sudah selesai
            [
                'pembeli'  => $userModels[5],
                'jasa'     => $jasaModels[3],
                'status'   => 'selesai',
                'rating'   => 4,
                'komentar' => 'Hasil editannya bagus, tapi waktu pengerjaan sedikit melebihi estimasi.',
            ],
            // Citra pesan jasa Budi (install software) — sudah selesai
            [
                'pembeli'  => $userModels[6],
                'jasa'     => $jasaModels[6],
                'status'   => 'selesai',
                'rating'   => 4,
                'komentar' => 'Cepat dan beres, harga juga terjangkau.',
            ],
            // Fauzi pesan jasa Dika (les matematika) — masih menunggu
            [
                'pembeli'  => $userModels[4],
                'jasa'     => $jasaModels[2],
                'status'   => 'menunggu',
                'rating'   => null,
                'komentar' => null,
            ],
            // Budi pesan jasa Citra (les bahasa inggris) — masih menunggu
            [
                'pembeli'  => $userModels[7],
                'jasa'     => $jasaModels[5],
                'status'   => 'menunggu',
                'rating'   => null,
                'komentar' => null,
            ],
            // Sinta pesan jasa Arya (web app) — masih menunggu
            [
                'pembeli'  => $userModels[1],
                'jasa'     => $jasaModels[4],
                'status'   => 'menunggu',
                'rating'   => null,
                'komentar' => null,
            ],
        ];

        foreach ($pesananData as $data) {
            $pesanan = Pesanan::create([
                'pembeli_id' => $data['pembeli']->id,
                'jasa_id'    => $data['jasa']->id,
                'harga'      => $data['jasa']->harga,
                'status'     => $data['status'],
            ]);

            // Buat ulasan kalau ada rating
            if ($data['rating']) {
                Ulasan::create([
                    'pesanan_id' => $pesanan->id,
                    'pemberi_id' => $data['pembeli']->id,
                    'jasa_id'    => $data['jasa']->id,
                    'rating'     => $data['rating'],
                    'komentar'   => $data['komentar'],
                ]);

                // Update rata-rata rating di jasa
                $avg = Ulasan::where('jasa_id', $data['jasa']->id)->avg('rating');
                $data['jasa']->update(['rating' => round($avg, 1)]);
            }

            // Buat notifikasi ke penyedia jasa
            Notifikasi::create([
                'user_id' => $data['jasa']->user_id,
                'pesan'   => 'Ada pemesan baru untuk jasa "<strong>' . $data['jasa']->judul . '</strong>" dari ' . $data['pembeli']->name . '.',
                'tipe'    => 'order',
                'dibaca'  => $data['status'] === 'selesai',
            ]);
        }
    }
}