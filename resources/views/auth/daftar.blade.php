@extends('layouts.dasar')
@section('judul', 'Daftar')
@section('isi')
<div class="auth">
  <section class="auth-kiri">
    <div class="merek"><i></i>Web Perpustakaan</div>
    <div>
      <h1>Sistem Data Buku Perpustakaan</h1>
      <p>Berbasis Laravel dan MySQL. Buat akun dengan nama, username, dan password, lalu kamu langsung masuk.</p>
    </div>
    @include('partials.ilustrasi')
  </section>
  <section class="auth-kanan">
    <div class="kotak">
      <h2>Daftar akun</h2>
      <p class="sub">Semua kolom wajib diisi.</p>

      @if ($errors->any())
        <div class="pesan err">
          <ul>
            @foreach ($errors->all() as $pesan)
              <li>{{ $pesan }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="post" action="{{ route('daftar') }}">
        @csrf
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" required autofocus autocomplete="name" value="{{ old('name') }}">
        <label for="username">Username</label>
        <input id="username" name="username" required autocomplete="username" value="{{ old('username') }}" placeholder="huruf, angka, atau _">
        <div class="dua">
          <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required minlength="6" autocomplete="new-password">
          </div>
          <div>
            <label for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password">
          </div>
        </div>
        <button class="tombol utama penuh" type="submit" style="margin-top:22px">Daftar dan masuk</button>
      </form>
      <p class="alihan">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
  </section>
</div>
@endsection
