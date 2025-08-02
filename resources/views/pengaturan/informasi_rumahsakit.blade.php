<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Informasi Rumah Sakit - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f5f5;
      display: flex;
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

    .section {
      background: white;
      padding: 100px;
      border-radius: 20px;
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
      max-width: 750px;
    }

    .section h2 {
      margin-bottom: 20px;
      color: #2e7d32;
      font-size: 24px;
      border-bottom: 2px solid #dcdcdc;
      padding-bottom: 10px;
    }

    .info-item {
      margin-bottom: 10px;
      display: flex;
      align-items: start;
      gap: 12px;
    }

    .info-item i {
      color: #2e7d32;
      font-size: 18px;
      margin-top: 4px;
    }

    .info-details label {
      font-weight: bold;
      display: block;
      color: #555;
    }

    .info-details p {
      margin: 0;
      color: #333;
    }

    .btn-primary {
      display: inline-block;
      background-color: #2e7d32;
      color: white;
      padding: 10px 18px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .btn-primary:hover {
      background-color: #1b5e20;
    }

    .info-item label {
      font-weight: bold;
      display: block;
      margin-bottom: 4px;
    }

    .info-item p {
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
  <div class="section">
    <h2>Informasi Rumah Sakit</h2>

    <!-- Deskripsi Rumah Sakit -->
    <div class="info-item">
      <i class="fas fa-info-circle"></i>
      <div class="info-details">
        <label>Tentang Rumah Sakit:</label>
        <p>{{ $data->tentang ?? '-' }}</p>
      </div>
    </div>

    <!-- Informasi Umum -->
    <div class="info-item">
      <i class="fas fa-hospital"></i>
      <div class="info-details">
        <label>Nama Rumah Sakit:</label>
        <p>{{ $data->nama_rs ?? '-' }}</p>
      </div>
    </div>

    <div class="info-item">
      <i class="fas fa-map-marker-alt"></i>
      <div class="info-details">
        <label>Alamat:</label>
        <p>{{ $data->alamat ?? '-' }}</p>
      </div>
    </div>

    <div class="info-item">
      <i class="fas fa-phone-alt"></i>
      <div class="info-details">
        <label>Nomor Telepon:</label>
        <p>{{ $data->telepon ?? '-' }}</p>
      </div>
    </div>

    <div class="info-item">
      <i class="fas fa-envelope"></i>
      <div class="info-details">
        <label>Email:</label>
        <p>{{ $data->email ?? '-' }}</p>
      </div>
    </div>

    <div class="info-item">
      <i class="fas fa-id-card"></i>
      <div class="info-details">
        <label>No. Izin Penghasil Limbah:</label>
        <p>{{ $data->no_izin_limbah ?? '-' }}</p>
      </div>
    </div>

    <!-- Peta Google Maps -->
    <div class="info-item" style="margin-top: 20px;">
      <i class="fas fa-map"></i>
      <div class="info-details">
        <label>Lokasi pada Peta:</label>
        <div style="margin-top: 10px;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31696.004494017093!2d107.75135089999999!3d-7.018579099999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e86eb68d5d09%3A0x39b39bffea8c6fdf!2sRSUD%20Majalaya!5e0!3m2!1sen!2sid!4v1689216812263!5m2!1sen!2sid"
            width="100%" height="300" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy">
          </iframe>
        </div>
      </div>
    </div>

    <!-- Tombol Edit -->
    <div style="margin-top: 30px;">
      <a href="{{ route('informasi_rs.edit') }}" class="btn-primary"><i class="fas fa-edit"></i> Edit Informasi</a>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.dropdown > a').forEach(function(menu) {
    menu.addEventListener('click', function(e) {
      e.preventDefault();
      const submenu = this.nextElementSibling;
      submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
    });
  });
</script>

</body>
</html>
