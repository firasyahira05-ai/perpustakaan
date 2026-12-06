<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $contoh = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 4],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 'Novel', 1],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, 'Novel', 3],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2002, 'Novel', 2],
            ['Pemrograman Web dengan PHP', 'Abdul Kadir', 'Andi Offset', 2018, 'Teknologi', 2],
            ['Dasar-Dasar Basis Data', 'Fathansyah', 'Informatika', 2015, 'Teknologi', 3],
            ['Algoritma dan Pemrograman', 'Rinaldi Munir', 'Informatika', 2016, 'Teknologi', 5],
            ['Kalkulus Jilid 1', 'Edwin J. Purcell', 'Erlangga', 2004, 'Sains', 2],
            ['Sapiens', 'Yuval Noah Harari', 'KPG', 2017, 'Sejarah', 2],
            ['Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 'Pengembangan Diri', 3],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'Pengembangan Diri', 4],
            ['Pengantar Ekonomi Mikro', 'N. Gregory Mankiw', 'Salemba Empat', 2014, 'Ekonomi', 1],
        ];

        foreach ($contoh as [$judul, $pengarang, $penerbit, $tahun, $kategori, $stok]) {
            Buku::create(compact('judul', 'pengarang', 'penerbit', 'tahun', 'kategori', 'stok'));
        }
    }
}
