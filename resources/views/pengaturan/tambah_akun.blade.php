@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="container">
  <h2 class="mb-4">Tambah Akun Baru</h2>

  @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form method="POST" action="{{ route('manajemen.store') }}">
      @csrf

      <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" class="form-control" required>
      </div>

      <div class="mb-3">
          <label>Peran</label>
          <select name="role" class="form-control" required>
              <option value="Admin">Admin</option>
              <option value="Pimpinan">Pimpinan</option>
              <option value="petugas">petugas</option>
          </select>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
