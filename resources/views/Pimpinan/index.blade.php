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

  .cards {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
  }

  .card {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
  }

  .card strong {
    font-size: 18px;
  }

  .penumpukan-warning {
background-color: #ffe4e1; /* merah muda */
border: 2px solid #ff4d4d; /* merah tegas */
color: #b30000;
animation: shake 0.4s ease-in-out 2;
}

/* Opsional: animasi goyang */
@keyframes shake {
0% { transform: translateX(0); }
25% { transform: translateX(-3px); }
50% { transform: translateX(3px); }
75% { transform: translateX(-2px); }
100% { transform: translateX(0); }
}


  .section {
    margin-bottom: 40px;
  }

  .section h3 {
    margin-bottom: 16px;
  }
  .limbah-section {
background: url('/images/bg-limbah.png') no-repeat center center / cover;
padding: 60px 20px;
border-radius: 10px;
position: relative;
color: white;
text-align: center;
}

.limbah-section .overlay {
background-color: rgba(0, 0, 0, 0.5); /* membuat teks mudah dibaca */
padding: 40px 20px;
border-radius: 10px;
}

.limbah-section h3 {
font-size: 28px;
text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
margin-bottom: 20px;
}

.limbah-section p {
max-width: 700px;
margin: 0 auto;
font-size: 16px;
line-height: 1.6;
text-shadow: 0 1px 2px rgba(0, 0, 0, 0.7);
}

  .pengangkutan table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
  }

  .pengangkutan th, .pengangkutan td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }

  .status {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    color: white;
    display: inline-block;
  }

  .sukses { background-color: #4caf50; }
  .gagal { background-color: #f44336; }
  .proses { background-color: #ff9800; }

  footer {
background-color: #f8f8f8;
color: #333;
padding: 30px 20px;
border-top: 1px solid #ddd;
display: flex;
flex-wrap: wrap;
justify-content: space-between;
gap: 20px;
font-size: 14px;
}

footer .info, footer .sosial {
flex: 1 1 300px;
}

  footer i {
    margin-right: 8px;
    color: #2e7d32;
  }

  footer .sosial a {
display: inline-block;
margin-right: 10px;
color: #333;
text-decoration: none;
}

footer .sosial a:hover {
color: #007bff;
}

  footer a {
    color: #2e7d32;
    text-decoration: none;
    display: block;
    margin-top: 5px;
  }

  @media (max-width: 768px) {
    .cards {
      flex-direction: column;
    }

    footer {
      flex-direction: column;
    }

    footer .info, footer .sosial {
      max-width: 100%;
      margin-bottom: 20px;
    }
    #chartLimbah {
max-width: 700px;
height: 300px;
margin: 0 auto 40px auto;
display: block;
}

  }
</style>
@endsection
@section('content')

<div class="content">
  <div class="header">
    <div>Rumah Sakit Umum Daerah Majalaya</div>
  </div>

  <!-- Semua isi utama dibungkus untuk bisa diganti dengan AJAX -->
  <div id="main-content">
    <div class="cards">
      <div class="card">
        <strong>Limbah B3</strong>
        <p>{{ $totalB3 }} Kg</p>
      </div>
      <div class="card">
        <strong>Limbah Non-B3</strong>
        <p>{{ $totalNonB3 }} Kg</p>
      </div>
      <div class="card {{ $penumpukan > 0 ? 'penumpukan-warning' : '' }}">
    <strong>Penumpukan</strong>
    <p>{{ $penumpukan }}</p>
  </div>
</div>

    <div class="row-chart-table">
    <div class="section" style="text-align: center; margin-bottom: 40px;">
    <div style="max-width: 600px; margin: 0 auto;">
      <canvas id="chartLimbah"></canvas>
  </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chartLimbah').getContext('2d');
  const chart = new Chart(ctx, {
      type: 'bar',
      data: {
          labels: {!! json_encode($limbahPerUnit->pluck('unit')) !!},
          datasets: [{
              label: 'Jumlah Limbah per Unit (Kg)',
              data: {!! json_encode($limbahPerUnit->pluck('total')) !!},
              backgroundColor: '#66bb6a',
          }]
      },
      options: {
          responsive: true,
          scales: {
              y: {
                  beginAtZero: true
              }
          }
      }
  });
</script>


    <div class="section pengangkutan">
      <h3>Pengangkutan Limbah</h3>
      <table>
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        @foreach($pengangkutan as $data)
    <tr>
      <td>{{ \Carbon\Carbon::parse($data->tgl_pengangkutan)->format('d/m/Y') }}</td>
      <td>{{ $data->kategori }}</td>
      <td>
        <span class="status 
          {{ $data->status == 'Belum diangkut' ? 'gagal' : ($data->status == 'Sedang diangkut' ? 'proses' : 'sukses') }}">
          {{ $data->status }}
        </span>
      </td>
    </tr>
  @endforeach
        </tbody>
      </table>
    </div>

    <div class="limbah-section">
  <div class="overlay">
    <h3>LIMBAH BAHAN BERBAHAYA DAN BERACUN</h3>
    <p>
      Limbah B3 (Bahan Berbahaya dan Beracun) medis adalah sisa dari suatu usaha atau kegiatan di fasilitas kesehatan yang mengandung bahan berbahaya dan beracun...
    </p>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="info">
    <p><i class="fas fa-map-marker-alt"></i> Jl. Cipaku No.87, Cipaku, Kec. Paseh, Kabupaten Bandung, Jawa Barat 40383</p>
    <p><i class="fas fa-phone"></i> (022) 5950035</p>
    <p><i class="fas fa-envelope"></i> RSUDMajalaya@gmail.com</p>
  </div>
  <div class="sosial">
    <strong>Kunjungi Sosial Media Kami!</strong>
    <p>Untuk informasi mengenai Rumah Sakit Majalaya, silahkan kunjungi sosial media kami di bawah ini:</p>
    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
    <a href="https://www.instagram.com/rsudmajalaya/?igsh=aHM4Mnd4bWd6Z2Vt#"><i class="fab fa-instagram"></i> Instagram</a>
    <a href="#"><i class="fab fa-youtube"></i> YouTube</a>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $('#menu-input').on('click', function (e) {
      e.preventDefault();
      $('#main-content').load('/input-data');
    });
  });
</script>
@endsection