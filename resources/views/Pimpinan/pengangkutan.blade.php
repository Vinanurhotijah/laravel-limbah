@extends('Pimpinan.sidebar')
@section('css')
<style>
  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    background-color: #f5f5f5;
  }

  .sidebar {
    width: 250px;
    background-color: #2e7d32;
    color: white;
    padding: 20px;
    height: 100vh;
    position: fixed;
  }

  .sidebar h2 {
    font-size: 16px;
    margin-bottom: 20px;
  }

  .menu {
    list-style: none;
    padding: 0;
  }

  .menu li {
    margin-bottom: 12px;
  }

  .menu a {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: 6px;
  }

  .menu a:hover {
    background-color: #388e3c;
  }

  .dropdown .submenu {
    display: none;
    margin-left: 20px;
  }

  .dropdown:hover .submenu {
    display: block;
  }

  .content {
    margin-left: 270px;
    padding: 30px;
    flex-grow: 1;
  }

  .header {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 30px;
  }

  .header div {
    background: #c8e6c9;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: bold;
    color: #1b5e20;
  }

  .search-bar {
    margin-bottom: 20px;
  }

  .search-bar input {
    padding: 10px;
    width: 300px;
    border-radius: 8px;
    border: 1px solid #ccc;
  }

  .table-container {
    overflow-x: auto;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
  }

  th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }

  .btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    color: white;
  }

  .btn-info { background-color: #03a9f4; }
  .btn-warning { background-color: #ffc107; color: #000; }
  .btn-danger { background-color: #f44336; }

  .pagination {
    margin-top: 20px;
    text-align: right;
  }

  form {
    display: inline;
  }
  .action-buttons {
      display: flex;
      gap: 6px;
      justify-content: center;
      align-items: center;
  }
  
  .action-buttons form {
      display: inline;
      margin: 0;
  }

  th {
    background-color: #f2f2f2;
  }

  .badge {
    padding: 5px 12px;
    border-radius: 16px;
    font-size: 13px;
    font-weight: bold;
    color: white;
  }

  .bg-success {
    background-color: #4CAF50;
  }

  .bg-warning {
    background-color: #FFEB3B;
    color: black;
  }

  .bg-danger {
    background-color: #F44336;
  }

  .icon-available {
    color: green;
  }

  .icon-missing {
    color: red;
  }
</style>
@endsection
    @section('content')
    <div class="content">
      <div class="header">
        <div>Rumah Sakit Umum Daerah Majalaya</div>
      </div>
    
      <h2>DATA PENGANGKUTAN</h2>
    
      <div class="search-bar">
      <form action="{{ route('pengangkutan.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
          <input type="text" name="search" placeholder="Cari nama limbah..." value="{{ request('search') }}" class="form-control">
          
          <input type="date" name="tanggal_pengangkutan" value="{{ request('tanggal_pengangkutan') }}" class="form-control" title="Filter tanggal">
          
          <select name="kategori" class="form-control">
              <option value="">-- Semua Kategori --</option>
              <option value="B3" {{ request('kategori') == 'B3' ? 'selected' : '' }}>B3</option>
              <option value="Non-B3" {{ request('kategori') == 'Non-B3' ? 'selected' : '' }}>Non-B3</option>
              <!-- Tambahkan kategori lainnya jika ada -->
          </select>
    
          <button type="submit" class="btn btn-success">Filter</button>
          <a href="{{ route('pengangkutan.index') }}" class="btn btn-secondary">Reset</a>
      </form>
    </div>
    
    
      <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Unit</th>
            <th>Kategori</th>
            <th>Tgl Pengangkutan</th>
            <th>Penyerah</th>
            <th>Penerima</th>
            <th>Bukti Serah Terima</th>
          </tr>
        </thead>
        <tbody>
        @forelse($detailPengangkutan as $item)
    <tr>
        <td>{{ $item->limbah->id }}</td>
        <td>{{ $item->limbah->nama_limbah }}</td>
        <td>{{ $item->limbah->unit }}</td>
        <td>{{ $item->limbah->kategori }}</td>
        <td>{{ $item->pengangkutan->waktu_pengangkutan }}</td>
    <td>{{ $item->pengangkutan->nama_penyerah }}</td>
    <td>{{ $item->pengangkutan->nama_penerima }}</td>
    <td>
    @if($item->pengangkutan->ttd_penyerah && $item->pengangkutan->ttd_penerima)
        <a href="{{ url('/bukti-serah-terima/' . $item->pengangkutan->id) }}" class="btn btn-info btn-sm" target="_blank">
            Lihat Bukti
        </a>
    @else
        <a href="{{ route('serah-terima.show', $item->pengangkutan->id) }}" class="btn btn-sm btn-success">
            Serah Terima
        </a>
    @endif
</td>
    </tr>
    @empty
    <tr>
        <td colspan="9" class="text-center">Data tidak ditemukan</td>
    </tr>
    @endforelse
      </tbody>
    </table>
    </div>
    
    
@endsection
