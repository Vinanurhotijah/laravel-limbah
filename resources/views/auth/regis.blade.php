@extends('layouts.login')

@section('content')
<div class="login-container">
  <!-- Kiri -->
  <div class="login-left">
    <div class="overlay">
      <div>
        <h1>SELAMAT DATANG DI<br>MONITORING LIMBAH B3!</h1>
        <a href="{{ route('login') }}" class="btn-start">MASUK</a>
      </div>
    </div>
  </div>

  <!-- Kanan -->
  <div class="login-right">
    <div class="login-box">
      <h2>Register</h2>
      <p>Monitoring Limbah B3</p>

      <form method="POST" action="/Daftar">
        @csrf

        <div class="form-group">
          <label for="name">Nama Lengkap</label>
          <input type="text" name="name" id="email" value="{{ old('name') }}" required>
          @error('name')
            <div class="text-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" value="{{ old('email') }}" required>
          @error('email')
            <div class="text-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" required>
          @error('password')
            <div class="text-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="role">Daftar Sebagai</label>
          <select name="role" id="role" required>
            <option value="">-- Pilih Peran --</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
          </select>
          @error('role')
            <div class="text-error">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn-login">Daftar</button>
      </form>
    </div>
  </div>
</div>
@endsection
