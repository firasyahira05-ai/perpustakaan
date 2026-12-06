@extends('layouts.dasar')
@section('judul', 'Koleksi Buku')
@section('isi')

@php
    $sedangEdit = $edit !== null;
    $nilai = fn ($kolom, $bawaan = '') => old($kolom, $sedangEdit ? $edit->$kolom : $bawaan);
@endphp

<div class="bar">
  <div class="isi">
    <div class="merek"><i></i>Web Perpustakaan</div>
    <div class="pengguna">
      <span>Halo, {{ auth()->user()->name }}</span>
      <form method="post" action="{{ route('keluar') }}">
        @csrf
        <button class="keluar" type="submit">Keluar</button>
      </form>
    </div>
  </div>
</div>

<header class="kepala">
  <div class="isi">
    <div>
      <h1>Sistem Data Buku Perpustakaan</h1>
      <p>Berbasis Laravel dan MySQL. Tambah, tampil, edit, hapus, dan cari buku berdasarkan judul atau pengarang.</p>
      <div class="statistik">
        <div><b>{{ $total }}</b><span>judul buku</span></div>
        <div><b>{{ $eksemplar }}</b><span>total eksemplar</span></div>
        <div><b>{{ $kategori }}</b><span>kategori</span></div>
      </div>
    </div>
    @include('partials.ilustrasi')
  </div>
</header>

<main class="wadah">

  {{-- FORM TAMBAH / EDIT --}}
  <section class="panel formulir">
    <h2>{{ $sedangEdit ? 'Ubah data buku' : 'Tambah buku' }}</h2>
    <p class="sub">{{ $sedangEdit ? 'Perbarui kolom yang perlu diubah, lalu simpan.' : 'Isi data buku yang baru masuk.' }}</p>

    @if ($errors->any())
      <div class="pesan err">
        <ul>
          @foreach ($errors->all() as $pesan)
            <li>{{ $pesan }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="post" action="{{ $sedangEdit ? route('buku.update', $edit) : route('buku.store') }}">
      @csrf
      @if ($sedangEdit) @method('PUT') @endif

      <label for="judul">Judul buku</label>
      <input id="judul" name="judul" required value="{{ $nilai('judul') }}" placeholder="Contoh: Laskar Pelangi">

      <label for="pengarang">Pengarang</label>
      <input id="pengarang" name="pengarang" required value="{{ $nilai('pengarang') }}" placeholder="Contoh: Andrea Hirata">

      <label for="penerbit">Penerbit</label>
      <input id="penerbit" name="penerbit" required value="{{ $nilai('penerbit') }}" placeholder="Contoh: Bentang Pustaka">

      <div class="dua">
        <div>
          <label for="tahun">Tahun terbit</label>
          <input id="tahun" type="number" name="tahun" required min="1000" max="{{ date('Y') + 1 }}" value="{{ $nilai('tahun', date('Y')) }}">
        </div>
        <div>
          <label for="stok">Jumlah stok</label>
          <input id="stok" type="number" name="stok" required min="0" value="{{ $nilai('stok', 1) }}">
        </div>
      </div>

      <label for="kategori">Kategori</label>
      <input id="kategori" name="kategori" list="daftar-kategori" required value="{{ $nilai('kategori') }}" placeholder="Pilih atau ketik sendiri">
      <datalist id="daftar-kategori">
        <option>Novel</option><option>Teknologi</option><option>Sains</option>
        <option>Sejarah</option><option>Pendidikan</option><option>Agama</option>
        <option>Ekonomi</option><option>Pengembangan Diri</option><option>Referensi</option>
      </datalist>

      <button class="tombol utama penuh" type="submit" style="margin-top:22px">{{ $sedangEdit ? 'Simpan perubahan' : 'Tambah buku' }}</button>
      @if ($sedangEdit)
        <a class="batal" href="{{ route('buku.index') }}">Batal mengubah</a>
      @endif
    </form>
  </section>

  {{-- RAK BUKU + CARI --}}
  <section class="panel">
    <h2>Rak buku</h2>
    <p class="sub">{{ $cari !== '' ? $daftar->count().' buku ditemukan.' : 'Semua buku diurutkan sesuai abjad judul.' }}</p>

    @if (session('sukses'))
      <div class="pesan ok">{{ session('sukses') }}</div>
    @endif

    <form class="cari" method="get" action="{{ route('buku.index') }}">
      <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari judul atau pengarang" aria-label="Cari buku">
      <button class="tombol kuning" type="submit">Cari</button>
      @if ($cari !== '')
        <a class="tombol garis" href="{{ route('buku.index') }}">Reset</a>
      @endif
    </form>

    @if ($daftar->isEmpty())
      <div class="kosong">
        @if ($cari !== '')
          <b>Tidak ada hasil untuk &ldquo;{{ $cari }}&rdquo;</b>
          Coba kata kunci lain atau periksa ejaan judul dan nama pengarang.
        @else
          <b>Rak masih kosong</b>
          Tambahkan buku pertama lewat formulir di samping.
        @endif
      </div>
    @else
      <div class="rak">
        @foreach ($daftar as $b)
          <div class="slot">
            <div class="buku p{{ $b->id % 3 }}" style="--c:{{ $b->warna() }};--t:{{ $b->warnaTeks() }}">
              <h3>{{ $b->judul }}</h3>
              <small>{{ $b->pengarang }}</small>
            </div>
            <div class="papan"></div>
            <div class="info">
              <div class="meta">{{ $b->penerbit }}, {{ $b->tahun }}</div>
              <span class="tag">{{ $b->kategori }}</span><span class="tag {{ $b->stok <= 1 ? 'sedikit' : '' }}">Stok {{ $b->stok }}</span>
              <div class="aksi">
                <a class="tombol kecil ubah" href="{{ route('buku.edit', $b) }}">Edit</a>
                <form method="post" action="{{ route('buku.destroy', $b) }}"
                      onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus buku "'.$b->judul.'"?') }})">
                  @csrf
                  @method('DELETE')
                  <button class="tombol kecil buang" type="submit">Hapus</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

</main>
@endsection
