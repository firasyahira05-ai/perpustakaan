<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = ['judul', 'pengarang', 'penerbit', 'tahun', 'kategori', 'stok'];

    protected $casts = ['tahun' => 'integer', 'stok' => 'integer'];

    // warna sampul buku mengikuti kategori
    public function warna(): string
    {
        $w = ['#1F5C4D', '#B8432F', '#E0A526', '#2F4B85', '#7A3E65', '#4C7A34', '#8A5A2B', '#256B7A'];
        return $w[crc32(strtolower($this->kategori)) % count($w)];
    }

    // teks gelap untuk sampul terang, putih untuk sampul gelap
    public function warnaTeks(): string
    {
        $hex = $this->warna();
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 160 ? '#16302B' : '#FFFFFF';
    }
}
