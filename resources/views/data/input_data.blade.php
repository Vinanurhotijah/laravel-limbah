<!DOCTYPE html> 
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Input Data Limbah - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      height: 100vh;
      overflow: hidden;
      background-color: #f5f5f5;
    }

    .sidebar {
      width: 250px;
      background-color: #2e7d32;
      color: white;
      padding: 20px;
      height: 100vh;
      position: fixed;
      overflow-y: auto;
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
      padding: 20px;
      height: 100vh;
      display: flex;
      flex-direction: row;
      overflow-x: auto;
      overflow-y: hidden;
      align-items: flex-start;
      gap: 20px;
    }

    .form-container {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
      height: calc(100vh - 40px);
      overflow-y: auto;
      flex: 0 0 auto;
      width: 900px;
      max-width: 100%;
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

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-grid label,
    .form-grid input,
    .form-grid select {
      width: 100%;
    }

    .full-width {
      grid-column: span 2;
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
      <a href="#"><i class="fas fa-cog"></i> Pengaturan <i class="fas fa-chevron-down"></i></a>
      <ul class="submenu">
        <li><a href="/pengaturan/informasi-rs"><i class="fas fa-hospital-alt"></i> Informasi Rumah Sakit</a></li>
        <li><a href="/pengaturan/manajemen-akun"><i class="fas fa-users-cog"></i> Manajemen Akun</a></li>
        <li>
          <form action="{{ route('logout') }}" method="POST" style="margin-left: 20px;">
            @csrf
            <button type="submit" style="background: none; border: none; color: white; padding: 0; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-sign-out-alt"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </li>
  </ul>
</div>

<div class="content">
  <div class="form-container">
    <h3>Input Data Limbah</h3>
    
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

    <form action="/data/input_data" method="POST">
        @csrf
        <div class="form-grid">
        <label for="limbah">Nama Limbah</label>
<div style="display: flex; gap: 10px;">
  <input list="daftar_limbah" name="nama_limbah" id="limbah" required style="flex:1;" placeholder="Ketik atau pilih limbah">
  <datalist id="daftar_limbah">
      @foreach(DB::table('referensi_limbah')->orderBy('nama_limbah')->get() as $item)
          <option value="{{ $item->nama_limbah }}">
      @endforeach
  </datalist>
  
  <button type="button" style="padding: 10px;" onclick="document.getElementById('modalTambahLimbah').style.display='block'">
    +
  </button>
</div>



      <label for="unit">Unit</label>
      <select id="unit" name="unit" required>
        <option value="">Pilih unit asal</option>
        <option value="IGD" {{ old('unitAsal') == 'IGD' ? 'selected' : '' }}>IGD</option>
        <option value="ICU" {{ old('unitAsal') == 'ICU' ? 'selected' : '' }}>ICU</option>
        <option value="Ruang Perawatan" {{ old('unitAsal') == 'Ruang Perawatan' ? 'selected' : '' }}>Ruang Perawatan</option>
        <option value="Laboratorium" {{ old('unitAsal') == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
        <option value="Radiologi" {{ old('unitAsal') == 'Radiologi' ? 'selected' : '' }}>Radiologi</option>
        <option value="Ruang Operasi" {{ old('unitAsal') == 'Ruang Operasi' ? 'selected' : '' }}>Ruang Operasi</option>
        <option value="Poliklinik" {{ old('unitAsal') == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
        <option value="Apotek" {{ old('unitAsal') == 'Apotek' ? 'selected' : '' }}>Apotek</option>
        <option value="Ruang Rawat Inap" {{ old('unitAsal') == 'Ruang Rawat Inap' ? 'selected' : '' }}>Ruang Rawat Inap</option>
        <option value="Ruang Administrasi dan Pendaftaran" {{ old('unitAsal') == 'Ruang Administrasi dan Pendaftaran' ? 'selected' : '' }}>Ruang Administrasi dan Pendaftaran</option>
      </select>

      <label for="kategori">Kategori limbah</label>
      <input type="text" name="kategori" id="kategori" placeholder="Kategori Limbah" readonly>

      <label for="jumlah">Jumlah (Kg)</label>
      <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" required>

      <label for="status">Status</label>
      <select id="status" name="status" required>
        <option value="">Pilih status</option>
        <option value="Belum diangkut" {{ old('status') == 'Belum diangkut' ? 'selected' : '' }}>Belum diangkut</option>
        <option value="Proses pengangkutan" {{ old('status') == 'Sedang diangkut' ? 'selected' : '' }}>Sedang diangkut</option>
        <option value="Selesai diangkut" {{ old('status') == 'Selesai diangkut' ? 'selected' : '' }}>Selesai diangkut</option>
      </select>

      <label for="tglPengemasan">Tanggal pengemasan</label>
      <input type="date" id="tglPengemasan" name="tglPengemasan" value="{{ old('tglPengemasan') }}" required>

      <label for="waktuPengemasan">Waktu pengemasan</label>
      <input type="time" id="waktuPengemasan" name="waktuPengemasan" value="{{ old('waktuPengemasan') }}" required>

      <label for="tglPengangkutan">Tanggal pengangkutan</label>
      <input type="date" id="tglPengangkutan" name="tglPengangkutan" value="{{ old('tglPengangkutan') }}" required>

      <label for="waktuPengangkutan">Waktu pengangkutan</label>
      <input type="time" id="waktuPengangkutan" name="waktuPengangkutan" value="{{ old('waktuPengangkutan') }}" required>

      <p><strong>Preview Barcode:</strong></p>
      <p id="barcodeText" style="font-weight: bold; margin-top: 5px;"></p>
      <div id="qrcode"></div>
      <div id="qrcode"></div>
<p id="barcodeText" style="margin-top: 10px; font-weight: bold;"></p>
      <input type="hidden" id="barcodeInput" name="barcode">

      <button type="submit">Simpan</button>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<script>
    $('#limbah').on('change', function () {
    let nama = $(this).val();

    if (nama.length >= 2) {
        $.ajax({
            url: '/get-kategori-limbah',
            type: 'GET',
            data: { nama: nama },
            success: function (data) {
                if (data && data.kategori) {
                    $('#kategori').val(data.kategori);

                    // Mapping kode awalan sesuai kategori
                    const kodeAwalan = {
                        'B3-Infeksius': 'INF',
                        'B3-Farmasi': 'FAR',
                        'B3-Sitotoksik': 'SIT',
                        'B3-Patologi': 'PAT',
                        'B3-Kimia': 'KIM',
                        'Non-B3': 'NB3'
                    };

                    const prefix = kodeAwalan[data.kategori] || 'UNK';
                    const randomNum = Math.floor(100000 + Math.random() * 900000);
                    const barcode = `${prefix}-${randomNum}`;
                    
                    $('#barcodeInput').val(barcode);


                     // Tampilkan QR code
                     $('#qrcode').empty(); // Kosongkan jika ada QR sebelumnya
                     new QRCode(document.getElementById("qrcode"), {
                        text: barcode,
                        width: 150,
                        height: 150,
                        colorDark : "#000000",
                        colorLight : "#ffffff",
                        correctLevel : QRCode.CorrectLevel.H
                    });

                    // Tampilkan teks barcode
                    document.getElementById("barcodeText").textContent = barcode;

                } else {
                   // Jika tidak ada di referensi → otomatis isi Non-B3
                   $('#kategori').val('Non-B3');

            $('#kategori').val('');
            $('#barcode').val('');
            $('#qrcode').empty();
          }
        },
        error: function () {
          $('#kategori').val('');
          $('#barcode').val('');
          $('#qrcode').empty();
        }
      });
    } else {
      $('#kategori').val('');
      $('#barcode').val('');
      $('#qrcode').empty();
    }
  });
</script>
<script>
  // Fungsi untuk mengisi tanggal dan waktu saat ini
  function setTanggalDanWaktuPengemasan() {
    const now = new Date();

    // Format tanggal: yyyy-mm-dd
    const tanggal = now.toISOString().split('T')[0];
    document.getElementById('tglPengemasan').value = tanggal;

    // Format waktu: hh:mm
    const jam = now.getHours().toString().padStart(2, '0');
    const menit = now.getMinutes().toString().padStart(2, '0');
    const waktu = `${jam}:${menit}`;
    document.getElementById('waktuPengemasan').value = waktu;
  }

  // Jalankan saat dokumen selesai dimuat
  document.addEventListener('DOMContentLoaded', setTanggalDanWaktuPengemasan);
</script>

<!-- Modal Tambah Limbah Baru -->
<div id="modalTambahLimbah" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:1000;">
  <div style="background:white; width:400px; margin:50px auto; padding:40px; border-radius:8px; position:relative;">
    <h4>Tambah Nama Limbah Baru</h4>
    <form action="{{ route('referensi-limbah.store') }}" method="POST">
      @csrf
      <label for="kode_limbah_baru">Kode</label>
      <input type="text" name="kode" id="kode_limbah_baru" required>

      <label for="nama_limbah_baru">Nama Limbah</label>
      <input type="text" name="nama_limbah" id="nama_limbah_baru" required>

      <label for="kategori_limbah_baru">Kategori</label>
      <select name="kategori" id="kategori_limbah_baru" required>
        <option value="">Pilih Kategori</option>
        <option value="B3-Infeksius">B3-Infeksius</option>
        <option value="B3-Farmasi">B3-Farmasi</option>
        <option value="B3-Sitotoksik">B3-Sitotoksik</option>
        <option value="B3-Patologi">B3-Patologi</option>
        <option value="B3-Kimia">B3-Kimia</option>
        <option value="Non-B3">Non-B3</option>
      </select>

      <label for="spesifikasi_limbah_baru">Spesifikasi</label>
      <input type="text" name="spesifikasi" id="spesifikasi_limbah_baru">

      <div style="margin-top: 15px;">
        <button type="submit">Simpan</button>
        <button type="button" onclick="document.getElementById('modalTambahLimbah').style.display='none'" style="background-color: gray;">Batal</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
