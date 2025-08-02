<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Limbah - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

    .content {
      margin-left: 270px;
      padding: 30px;
      flex-grow: 1;
    }

    .form-container {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
    }

    label {
      margin-top: 10px;
      display: block;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin: 5px 0 20px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }

    button {
      background-color: #4caf50;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #388e3c;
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

  <!-- MAIN CONTENT -->
  <div class="content">
    <div class="header">
    </div>
    
  <div class="section">
    <div class="form-container">
    <h3>Edit Data Limbah</h3>

    @if(session('success'))
    <div style="color: green;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
      <div style="color: red;">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('limbah.update', $limbah->id) }}" method="POST" style="margin-top: 20px;">
      @csrf
      @method('PUT')

        <label>Nama Limbah</label><br>
        <input type="text" name="nama_limbah" value="{{ $limbah->nama_limbah }}" required style="width: 100%; padding: 10px;">

        <label>Unit</label><br>
        <input type="text" name="unit" value="{{ $limbah->unit }}" required style="width: 100%; padding: 10px;">

        <label>Kategori</label><br>
        <select name="kategori" required style="width: 100%; padding: 10px;">
          @foreach(['B3-Infeksius', 'B3-Farmasi', 'B3-Sitotoksik', 'B3-Patologi', 'B3-Kimia', 'Non-B3'] as $kategori)
            <option value="{{ $kategori }}" {{ $limbah->kategori == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
          @endforeach
        </select>

        <label>Jumlah (Kg)</label><br>
        <input type="number" name="jumlah" value="{{ $limbah->jumlah }}" required style="width: 100%; padding: 10px;">

        <label>Status</label><br>
        <input type="text" name="status" value="{{ $limbah->status }}" required style="width: 100%; padding: 10px;">

        <label>Tanggal Pengemasan</label><br>
        <input type="date" name="tglPengemasan" value="{{ $limbah->tgl_pengemasan }}" required style="width: 100%; padding: 10px;">

        <label>Waktu Pengemasan</label><br>
        <input type="time" name="waktuPengemasan" value="{{ $limbah->waktu_pengemasan }}" required style="width: 100%; padding: 10px;">

        <label>Tanggal Pengangkutan</label><br>
        <input type="date" name="tglPengangkutan" value="{{ $limbah->tgl_pengangkutan }}" required style="width: 100%; padding: 10px;">

        <label>Waktu Pengangkutan</label><br>
        <input type="time" name="waktuPengangkutan" value="{{ $limbah->waktu_pengangkutan }}" required style="width: 100%; padding: 10px;">
      

      <button type="submit" style="padding: 10px 20px; background-color: #2e7d32; color: white; border: none; border-radius: 5px;">Simpan</button>
      <button type="submit" style="padding: 10px 20px; background-color: #2e7d32; color: white; border: none; border-radius: 5px;">Batal</button>
    </form>
  </div>
</div>

</body>
</html>
