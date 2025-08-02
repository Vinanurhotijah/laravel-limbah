@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="container">
    <h2>Edit Akun</h2>
    <form method="POST" action="{{ route('manajemen.update', $user->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
</div>
@endsection
