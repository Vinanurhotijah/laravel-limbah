<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      width: 100%;
  background-color: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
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

    .filter-form {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 20px;
      align-items: end;
    }

    .btn-download {
      background-color: #4caf50;
      color: white;
      padding: 8px 20px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
    }

    .charts-row {
  display: flex;
  justify-content: center;
  gap: 20px; /* jarak antar grafik */
  margin-top: 40px; /* jarak antara tabel dan grafik */
  flex-wrap: wrap; /* biar responsif kalau sempit */
}

.chart-container {
  background-color: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 500px; /* batasi lebar */
}

table tr:nth-child(even) {
  background-color: #f9f9f9;
}

table tr:hover {
  background-color: #f1f1f1;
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
  <h2>LAPORAN LIMBAH B3</h2>

  <form class="filter-form" method="GET" action="{{ route('laporan.index') }}">
    <div>
      <label>Periode Awal</label>
      <input type="date" name="start" class="form-control" value="{{ request('start') }}">
    </div>
    <div>
      <label>Periode Akhir</label>
      <input type="date" name="end" class="form-control" value="{{ request('end') }}">
    </div>
    <div>
      <label>Kategori</label>
      <select name="kategori" class="form-control">
        <option value="">Semua</option>
        @foreach($kategoriList as $kategori)
          <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label>Unit</label>
      <select name="unit" class="form-control">
        <option value="">Semua</option>
        @foreach($unitList as $unit)
          <option value="{{ $unit }}" {{ request('unit') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <button type="submit" class="btn btn-success">Filter</button>
    </div>
    <div>
      <a href="{{ route('laporan.download', request()->all()) }}" class="btn btn-download"><i class="fas fa-download"></i> Download</a>
    </div>
  </form>

<div class="table-container">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Limbah</th>
        <th>Unit</th>
        <th>Kategori</th>
        <th>Jumlah</th>
        <th>Tanggal Pengemasan</th>
        <th>Status</th>
        <th>Tanggal Pengangkutan</th>
        <th>Penyerah</th>
        <th>Penerima</th>
      </tr>
    </thead>
    <tbody>
      @forelse($limbah as $item)
        <tr>
          <td>{{ $item->id }}</td>
          <td>{{ $item->nama_limbah }}</td>
          <td>{{ $item->unit }}</td>
          <td>{{ $item->kategori }}</td>
          <td>{{ $item->jumlah }} {{ $item->satuan ?? '' }}</td>
          <td>{{ $item->tgl_pengemasan }}</td>
          <td>{{ ucfirst($item->status) }}</td>
          <td>
  {{ $item->detailPengangkutan->first()->pengangkutan->waktu_pengangkutan ?? '-' }}
</td>
<td>
  {{ $item->detailPengangkutan->first()->pengangkutan->nama_penyerah ?? '-' }}
</td>
<td>
  {{ $item->detailPengangkutan->first()->pengangkutan->nama_penerima ?? '-' }}
</td>

      @empty
        <tr>
          <td colspan="11">Tidak ada data ditemukan.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">
    {{ $limbah->appends(request()->except('page'))->links() }}
  </div>

  <div class="charts-row">
  <div class="chart-container">
    <canvas id="chartPerUnit" height="100"></canvas>
  </div>
  <div class="chart-container">
    <canvas id="chartPerKategori" height="100"></canvas>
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
<script>
  const ctxUnit = document.getElementById('chartPerUnit').getContext('2d');
  const ctxKategori = document.getElementById('chartPerKategori').getContext('2d');

  new Chart(ctxUnit, {
    type: 'bar',
    data: {
      labels: {!! json_encode(array_keys($unitCount)) !!},
      datasets: [{
        label: 'Jumlah Limbah per Unit',
        data: {!! json_encode(array_values($unitCount)) !!},
        backgroundColor: '#66bb6a'
      }]
    }
  });

  new Chart(ctxKategori, {
    type: 'bar',
    data: {
      labels: {!! json_encode(array_keys($kategoriCount)) !!},
      datasets: [{
        label: 'Jumlah Limbah per Kategori',
        data: {!! json_encode(array_values($kategoriCount)) !!},
        backgroundColor: '#42a5f5'
      }]
    }
  });
</script>

</body>
</html>
