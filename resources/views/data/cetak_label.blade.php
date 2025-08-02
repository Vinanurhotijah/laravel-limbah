<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cetak Label Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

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

    .label {
      width: 120mm;
      height: 108mm;
      padding: 10mm;
      background-color: yellow;
      border: 2px solid black;
      box-sizing: border-box;
      position: relative;
    }

    h3.peringatan {
      color: red;
      text-align: center;
      font-weight: bold;
      font-size: 18px;
      margin: 0;
    }

    .judul {
      text-align: center;
      font-size: 15px;
      font-weight: bold;
      margin-top: 4px;
      border-bottom: 2px solid black;
      padding-bottom: 4px;
    }

    .label-content {
      font-size: 13px;
      margin-top: 10px;
      line-height: 1.6;
    }

    .label-content .section {
      margin-top: 5px;
    }

    .label p {
      margin: 0;
    }

    .qr-section {
      position: absolute;
      bottom: 10mm;
      left: 10mm;
      display: flex;
      align-items: center;
    }

    .qr-section img {
      width: 75px;
      height: 75px;
    }

    .barcode-text {
      margin-left: 10px;
      font-size: 13px;
      font-weight: bold;
    }
    .btn-kembali {
  background-color: #2e7d32;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  margin-bottom: 20px;
}

.btn-kembali:hover {
  background-color: #388e3c;
}

@media print {
  .btn-kembali {
    display: none;
  }
}


    @media print {
      body {
        margin: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .sidebar,
      .header,
      .content > *:not(.label) {
        display: none !important;
      }

      .content {
        margin: 0;
        padding: 0;
      }

      .label {
        page-break-after: always;
        background-color: yellow !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body onload="window.print()">
  <!-- SIDEBAR -->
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
      <li><a href="/notifikasi"><i class="fas fa-bell"></i> Notifikasi
      @if($notifikasiTerlambat > 0)
      <span style="width:10px; height:10px; background:red; border-radius:50%; display:inline-block; margin-left:10px;"></span>
      @endif</a></li>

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
      <div>Rumah Sakit Umum Daerah Majalaya</div>
    </div>

    <button class="btn-kembali" onclick="window.location.href='/data/data_limbah'">← Kembali ke Data Limbah</button>
    
    @php
  $isB3 = Str::startsWith($limbah->kategori, 'B3');
  $bgColor = $isB3 ? 'yellow' : '#AFEEEE'; // kuning untuk B3, hijau muda untuk Non-B3
@endphp

<div class="label" style="background-color: {{ $bgColor }};">
  @if ($isB3)
    <h3 class="peringatan">PERINGATAN !</h3>
    <div class="judul">LIMBAH BAHAN BERBAHAYA DAN BERACUN</div>
  @else
    <div class="judul" style="text-align:center; font-size:16px; font-weight:bold; padding-bottom:4px;">
      LIMBAH NON B3 - TIDAK BERBAHAYA
    </div>
  @endif

  <div class="label-content">
    <div class="section"><strong>PENGHASIL :</strong></div>
    <p>ALAMAT&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $informasi->alamat ?? '-' }}</p>
    <p>TELP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $informasi->telepon ?? '-' }}</p>

    <div class="section"><strong>NOMOR PENGHASIL :</strong> {{ $informasi->no_izin_limbah ?? '-' }}</div>
    <p>TGL. PENGEMASAN&nbsp;&nbsp;: {{ $limbah->tgl_pengemasan ?? '-' }}</p>
    <p>KATEGORI LIMBAH&nbsp;&nbsp;: {{ $limbah->kategori ?? '-' }}</p>
  </div>

  <div class="qr-section">
    {!! $qrCode !!}
    <div class="barcode-text">{{ $limbah->barcode ?? '-' }}</div>
  </div>
</div>

</body>
</html>
