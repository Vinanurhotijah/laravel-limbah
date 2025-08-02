@extends('layouts.app')

@section('title', 'Edit Informasi Rumah Sakit')

@section('content')
<div class="content">
  <div class="section">
    <h2>Edit Informasi Rumah Sakit</h2>

    <form action="{{ route('informasi_rs.update') }}" method="POST">
      @csrf
      @method('PUT')

      <label>Nama Rumah Sakit</label>
      <input type="text" name="nama_rs" value="{{ $informasi->nama_rs }}" required>

      <label>Alamat</label>
      <textarea name="alamat" rows="3" required>{{ $informasi->alamat }}</textarea>

      <label>Nomor Telepon</label>
      <input type="text" name="telepon" value="{{ $informasi->telepon }}" required>

      <label>Email</label>
      <input type="email" name="email" value="{{ $informasi->email }}" required>

      <label>No. Izin Penghasil Limbah</label>
      <input type="text" name="no_izin_limbah" value="{{ $informasi->no_izin_limbah }}" required>

      <div class="btn-group">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('informasi_rs.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  .content {
    padding: 30px;
  }
  .section {
    background: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 700px;
    margin: auto;
    box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
  }
  .section h2 {
    margin-bottom: 20px;
    color: #2e7d32;
  }
  label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
  }
  input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
  }
  .btn-group {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
  }
  .btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    font-weight: bold;
  }
  .btn-primary {
    background-color: #2e7d32;
  }
  .btn-secondary {
    background-color: #757575;
    text-decoration: none;
    display: inline-block;
    text-align: center;
  }
  .btn:hover {
    opacity: 0.9;
  }
</style>
@endpush
