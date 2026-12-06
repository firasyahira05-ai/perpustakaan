@extends('layouts.dasar')
@section('judul', 'Masuk')
@section('isi')
<div class="auth">
  <section class="auth-kiri">
    <div class="merek"><i></i>Web Perpustakaan</div>
    <div>
      <h1>Sistem Data Buku Perpustakaan</h1>
      <p>Berbasis Laravel dan MySQL. Masuk untuk mencatat, mencari, dan mengatur koleksi buku.</p>
    </div>
    @include('partials.ilustrasi')
  </section>
  <section class="auth-kanan">
    <div class="kotak">
      <h2>Masuk</h2>
      <p class="sub">Gunakan username dan password akunmu.</p>

      @if (session('sukses'))
        <div class="pesan ok">{{ session('sukses') }}</div>
      @endif
      @if ($errors->any())
        <div class="pesan err">{{ $errors->first() }}</div>
      @endif

      <form method="post" action="{{ route('login') }}">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" required autofocus autocomplete="username" value="{{ old('username') }}">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        <button class="tombol utama penuh" type="submit" style="margin-top:22px">Masuk</button>
      </form>
      <p class="alihan">Belum punya akun? <a href="{{ route('daftar') }}">Daftar akun baru</a></p>
    </div>
  </section>
</div>
@endsection
