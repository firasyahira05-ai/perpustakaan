<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    private function aturan(): array
    {
        return [
            'judul'     => 'required|string|max:150',
            'pengarang' => 'required|string|max:100',
            'penerbit'  => 'required|string|max:100',
            'tahun'     => 'required|integer|between:1000,' . (date('Y') + 1),
            'kategori'  => 'required|string|max:50',
            'stok'      => 'required|integer|min:0',
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka.',
            'between'  => ':attribute harus antara :min dan :max.',
            'min'      => ':attribute minimal :min.',
            'max'      => ':attribute terlalu panjang (maksimal :max karakter).',
        ];
    }

    // data untuk halaman: daftar buku, hasil cari, statistik, dan buku yang sedang diedit
    private function dataHalaman(Request $request, ?Buku $edit = null): array
    {
        $cari = trim((string) $request->query('cari', ''));

        $query = Buku::query();
        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('pengarang', 'like', "%{$cari}%");
            });
        }

        return [
            'daftar'    => $query->orderBy('judul')->get(),
            'cari'      => $cari,
            'edit'      => $edit,
            'total'     => Buku::count(),
            'eksemplar' => (int) Buku::sum('stok'),
            'kategori'  => Buku::query()->distinct()->count('kategori'),
        ];
    }

    // TAMPIL + CARI
    public function index(Request $request)
    {
        return view('buku.index', $this->dataHalaman($request));
    }

    // TAMBAH
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        Buku::create($data);

        return redirect()->route('buku.index')->with('sukses', 'Buku baru sudah ditambahkan ke rak.');
    }

    // FORM EDIT (memakai halaman yang sama)
    public function edit(Request $request, Buku $buku)
    {
        return view('buku.index', $this->dataHalaman($request, $buku));
    }

    // SIMPAN EDIT
    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $buku->update($data);

        return redirect()->route('buku.index')->with('sukses', 'Perubahan data buku sudah disimpan.');
    }

    // HAPUS
    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('sukses', 'Buku sudah dihapus dari rak.');
    }
}
