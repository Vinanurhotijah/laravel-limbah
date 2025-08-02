@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<div class="container">
  <h2 class="mb-4">Manajemen Akun</h2>

  @if (session('success'))
      <div class="alert alert-success">
          {{ session('success') }}
      </div>
  @endif
  <div class="mb-3 text-end">
    <a href="{{ route('manajemen.create') }}" class="btn btn-success">+ Tambah Akun</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-success text-center">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Peran</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $user)
        <tr class="text-center">
          <td>{{ $loop->iteration }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ ucfirst($user->role ?? '-') }}</td>
          <td>
            @if(auth()->user()->id == $user->id)
              <a href="{{ route('manajemen.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
            @else
              <span class="text-muted">-</span>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
