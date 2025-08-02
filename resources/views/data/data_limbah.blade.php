<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Data Limbah - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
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

  </style>
</head>
<body>

<div class="sidebar">
  <h2>MONITORING LIMBAH B3</h2>
  <ul class="menu">
    <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
    <li class="dropdown">
      <a href="#"><i class="fas fa-database"></i> Data <i class="fas fa-chevron-down"></i></a>
      <ul class="submenu">
        <li><a href="/data/input_data"><i class="fas fa-plus-circle"></i> Input Data</a></li>
        <li><a href="/data/data_limbah"><i class="fas fa-database"></i> Data Limbah</a></li>
      </ul>
    </li>
    <li><a href="/pengangkutan"><i class="fas fa-truck"></i> Pengangkutan</a></li>
    <li><a href="/laporan"><i class="fas fa-file-alt"></i> Laporan</a></li>
    <li class="dropdown">
      <a href="#"><i class="fas fa-cog"></i> Pengaturan <i class="fas fa-chevron-down"></i></a>
      <ul class="submenu">
        <li><a href="/pengaturan/informasi-rs"><i class="fas fa-hospital-alt"></i> Informasi Rumah Sakit</a></li>
        <li><a href="/pengaturan/manajemen-akun"><i class="fas fa-users-cog"></i> Manajemen Akun</a></li>
        <li><form action="{{ route('logout') }}" method="POST" style="margin-left: 20px;">
        @csrf
        <button type="submit" style="background: none; border: none; color: white; padding: 0; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-sign-out-alt"></i> Logout </button></form></li>
      </ul>
    </li>
  </ul>
</div>

<div class="content">
  <div class="header">
    <div>Rumah Sakit Umum Daerah Majalaya</div>
  </div>

  <h2>DAFTAR DATA LIMBAH</h2>

  <div class="search-bar">
    <form action="{{ route('limbah.index') }}" method="GET">
        <input type="text" name="search" placeholder="Cari data limbah..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-success">Cari</button>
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
          <th>Jumlah</th>
          <th>Tanggal Pengemasan</th>
          <th>Tanggal Pengangkutan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($dataLimbah as $item)
          <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->nama_limbah ?? '-' }}</td>
            <td>{{ $item->unit ?? '-' }}</td>
            <td>{{ $item->kategori ?? '-' }}</td>
            <td>{{ $item->jumlah ?? 0 }}</td>
            <td>{{ $item->tgl_pengemasan ?? '-' }}</td>
            <td>{{ $item->tgl_pengangkutan ?? '-' }}</td>
            <td>
                <div class="action-buttons">
                    <a href="{{ route('limbah.cetak', $item->id) }}" class="btn btn-info">Cetak</a>
                    @if(Route::has('limbah.edit'))
                    <a href="{{ route('limbah.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                    @endif
                    
                    <form action="{{ route('limbah.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
              </form>
            </div>
        </td>
    </tr>
        @empty
          <tr>
            <td colspan="8">Tidak ada data limbah.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pagination">
    {{ $dataLimbah->links() }}
  </div>
</div>
<style>
/* Container pagination */
.pagination {
  display: flex;
  justify-content: center;
  margin-top: 20px;
  font-family: Arial, sans-serif;
}

/* Styling elemen pagination default Laravel */
.pagination nav {
  display: flex;
  justify-content: center;
}

.pagination .hidden {
  display: none;
}

.pagination .flex {
  display: flex;
  list-style: none;
  padding: 0;
  margin: 0;
  gap: 4px;
}

.pagination .flex li {
  display: inline;
}

.pagination .flex li a,
.pagination .flex li span {
  display: inline-block;
  padding: 6px 12px;
  font-size: 14px;
  color: #333;
  text-decoration: none;
  border: 1px solid #ddd;
  border-radius: 4px;
  transition: all 0.2s ease-in-out;
  background-color: #f9f9f9;
}

/* Hover dan active */
.pagination .flex li a:hover {
  background-color: #007bff;
  color: white;
  border-color: #007bff;
}

.pagination .flex li span[aria-current="page"] {
  background-color: #007bff;
  color: white;
  border-color: #007bff;
}
</style>

</body>
</html>
