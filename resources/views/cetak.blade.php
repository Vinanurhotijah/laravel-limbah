<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Serah Terima Limbah</title>
  <style>
    body {
      font-family: 'Times New Roman', serif;
      font-size: 11px;
    }

    .header {
      text-align: center;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 14px;
      margin: 0;
    }

    .info-table, .limbah-table {
      width: 100%;
      margin-top: 10px;
      border-collapse: collapse;
    }

    .info-table td {
      padding: 2px 0;
    }

    .limbah-table th, .limbah-table td {
      border: 1px solid #000;
      padding: 4px;
      text-align: center;
    }

    .signature-section {
      margin-top: 20px;
      text-align: center;
    }

    .signature-box {
      display: inline-block;
      width: 30%;
      vertical-align: top;
    }

    .signature-box img {
      height: 60px;
      margin-top: 5px;
      object-fit: contain;
    }

    .photo-section {
    display: flex;
    justify-content: space-between;
    margin-top: 50px;
    text-align: center;
}

.photo-box {
    display: inline-block;
    width: 48%;
    padding: 10px;
    box-sizing: border-box;
}

.photo-box img {
    height: 120px;
    object-fit: contain;
    margin-top: 10px;
}


    .photo img {
      height: 100px;
      object-fit: contain;
    }

    .footer {
      margin-top: 15px;
      text-align: center;
      font-size: 9px;
    }

    hr {
      margin: 5px 0 10px 0;
    }
  </style>
</head>
<style>
  @page {
    size: A4;
    margin: 20mm 15mm;
  }

  body {
    margin: 0;
  }
</style>

<body>

  <div class="header">
    <h2>Bukti Serah Terima Limbah</h2>
    <p>Rumah Sakit Umum Daerah Majalaya</p>
    <hr>
  </div>

  <table class="info-table">
    <tr><td><strong>Tanggal Pengangkutan:</strong></td><td>{{ $pengangkutan->tanggal_pengangkutan }}</td></tr>
    <tr><td><strong>Penyerah (RS):</strong></td><td>{{ $pengangkutan->nama_penyerah }}</td></tr>
    <tr><td><strong>Pengangkut:</strong></td><td>{{ $serahTerima->nama_pengangkut }}</td></tr>
    <tr><td><strong>Penerima (Pihak ke-3):</strong></td><td>{{ $pengangkutan->nama_penerima }}</td></tr>
    <tr><td><strong>Plat Mobil:</strong></td><td>{{ $serahTerima->plat_nomor_diterima }}</td></tr>
  </table>

  <h4>Daftar Limbah yang Diserahkan</h4>
  <table class="limbah-table">
    <thead>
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

  <div class="signature-section">
    <div class="signature-box">
      <p><strong>Penyerah</strong></p>
      @if($serahTerima->ttd_penyerah && file_exists(public_path('storage/' . $serahTerima->ttd_penyerah)))
        <img src="{{ public_path('storage/' . $serahTerima->ttd_penyerah) }}">
      @else
        <p><em>(Belum ada tanda tangan)</em></p>
      @endif
      <p>( {{ $pengangkutan->nama_penyerah }} )</p>
    </div>

    <div class="signature-box">
      <p><strong>Pengangkut</strong></p>
      @if($serahTerima->ttd_pengangkut && file_exists(public_path('storage/' . $serahTerima->ttd_pengangkut)))
        <img src="{{ public_path('storage/' . $serahTerima->ttd_pengangkut) }}">
      @else
        <p><em>(Belum ada tanda tangan)</em></p>
      @endif
      <p>( {{ $serahTerima->nama_pengangkut }} )</p>
    </div>

    <div class="signature-box">
      <p><strong>Penerima</strong></p>
      @if($serahTerima->ttd_penerima && file_exists(public_path('storage/' . $serahTerima->ttd_penerima)))
        <img src="{{ public_path('storage/' . $serahTerima->ttd_penerima) }}">
      @else
        <p><em>(Belum ada tanda tangan)</em></p>
      @endif
      <p>( {{ $pengangkutan->nama_penerima }} )</p>
    </div>
  </div>

  <div class="photo-section">
    <div class="photo-box">
        <strong>Foto Mobil</strong><br>
        @if($serahTerima->foto_mobil && file_exists(public_path('storage/' . $serahTerima->foto_mobil)))
            <img src="{{ public_path('storage/' . $serahTerima->foto_mobil) }}" alt="Foto Mobil">
        @else
            <p>(Belum ada foto)</p>
        @endif
    </div>

    <div class="photo-box">
        <strong>Bukti Limbah Sampai Tujuan</strong><br>
        @if($serahTerima->foto_bukti_limbah && file_exists(public_path('storage/' . $serahTerima->foto_bukti_limbah)))
            <img src="{{ public_path('storage/' . $serahTerima->foto_bukti_limbah) }}" alt="Foto Limbah">
        @else
            <p>(Belum ada bukti)</p>
        @endif
    </div>
</div>


  <div class="footer">
  Dokumen ini menjadi bukti bahwa limbah telah diserahkan dan dikelola sesuai prosedur, serta tidak dibuang di tempat yang tidak sesuai ketentuan.
  </div>

</body>
</html>
