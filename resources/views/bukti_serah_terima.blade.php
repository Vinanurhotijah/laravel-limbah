<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Serah Terima Limbah</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      font-family: 'Times New Roman', Times, serif;
      background-color: #f9f9f9;
      padding: 30px;
    }
    .container {
      background: #fff;
      padding: 40px;
      border-radius: 8px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
    }
    .header {
      text-align: center;
      margin-bottom: 30px;
    }
    .header h2 {
      margin-bottom: 5px;
      font-weight: bold;
      text-transform: uppercase;
    }
    .section-title {
      font-weight: bold;
      margin-top: 30px;
      text-decoration: underline;
    }
    table th, table td {
      vertical-align: middle;
    }
    .signature {
      margin-top: 50px;
    }
    .signature .col {
      text-align: center;
    }
    .signature img {
      max-height: 100px;
      object-fit: contain;
    }
    .btn-download {
      margin-top: 30px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h2>Bukti Serah Terima Limbah</h2>
    <p>Rumah Sakit Umum Daerah Majalaya</p>
    <hr>
  </div>

  <div>
    <p><strong>Tanggal Pengangkutan:</strong> {{ $pengangkutan->tanggal_pengangkutan }}</p>
    <p><strong>Penyerah (RS):</strong> {{ $pengangkutan->nama_penyerah }}</p>
    <p><strong>Pengangkut :</strong> {{ $serahTerima->nama_pengangkut }}</p>
    <p><strong>Penerima (Pihak ke-3):</strong> {{ $pengangkutan->nama_penerima }}</p>
    <p><strong>Plat Mobil :</strong> {{ $serahTerima-> plat_nomor_diterima}}</p>
  </div>

  <div class="section-title">Daftar Limbah yang Diserahkan</div>
  <table class="table table-bordered mt-3">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Nama Limbah</th>
        <th>Unit</th>
        <th>Kategori</th>
        <th>Jumlah</th>
      </tr>
    </thead>
    <tbody>
      @foreach($pengangkutan->detail as $index => $detail)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $detail->limbah->nama_limbah ?? '-' }}</td>
          <td>{{ $detail->limbah->unit ?? '-' }}</td>
          <td>{{ $detail->limbah->kategori ?? '-' }}</td>
          <td>{{ $detail->limbah->jumlah ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="signature row mt-5">
  <div class="col">
    <p><strong>Penyerah</strong></p>
    @if($serahTerima->ttd_penyerah)
      <img src="{{ asset('storage/' . $serahTerima->ttd_penyerah) }}" alt="Tanda Tangan Penyerah">
    @else
      <div class="text-muted">Belum ada tanda tangan</div>
    @endif
    <p class="mt-2">( {{ $pengangkutan->nama_penyerah }} )</p>
  </div>
  <div class="col">
    <p><strong>Pengangkut</strong></p>
    @if($serahTerima->ttd_penyerah)
      <img src="{{ asset('storage/' . $serahTerima->ttd_penyerah) }}" alt="Tanda Tangan Penyerah">
    @else
      <div class="text-muted">Belum ada tanda tangan</div>
    @endif
    <p class="mt-2">( {{ $serahTerima->nama_pengangkut }} )</p>
  </div>
  <div class="col">
    <p><strong>Penerima</strong></p>
    @if($serahTerima->ttd_penerima)
      <img src="{{ asset('storage/' . $serahTerima->ttd_penerima) }}" alt="Tanda Tangan Penerima">
    @else
      <div class="text-muted">Belum ada tanda tangan</div>
    @endif
    <p class="mt-2">( {{ $pengangkutan->nama_penerima }} )</p>
  </div>
</div>
<div class="row mt-5">
  <div class="col text-center">
    <p><strong>Foto Mobil</strong></p>
    @if($serahTerima->foto_mobil)
      <img src="{{ asset('storage/' . $serahTerima->foto_mobil) }}" alt="Foto Mobil" class="img-fluid" style="max-height: 200px;">
    @else
      <div class="text-muted">Belum ada foto mobil</div>
    @endif
  </div>
  <div class="col text-center">
    <p><strong>Bukti Limbah Sampai Tujuan</strong></p>
    @if($serahTerima->foto_bukti_limbah)
      <img src="{{ asset('storage/' . $serahTerima->foto_bukti_limbah) }}" alt="Bukti limbah" class="img-fluid" style="max-height: 200px;">
    @else
      <div class="text-muted">Belum ada bukti limbah</div>
    @endif
  </div>
</div>


  <div class="text-center btn-download">
    <a href="{{ route('pengangkutan.download-pdf', $pengangkutan->id) }}" class="btn btn-outline-primary">
      <i class="fas fa-download"></i> Download PDF
    </a>
  </div>
</div>

</body>
</html>
