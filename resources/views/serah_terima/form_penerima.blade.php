<!-- resources/views/serah_terima/form_penerima.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Penerimaan Limbah</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 600px;
      margin: auto;
      padding: 20px;
    }
    label {
      font-weight: bold;
    }
    input[type="text"], input[type="file"] {
      width: 100%;
      margin-top: 5px;
      margin-bottom: 15px;
      padding: 8px;
    }
    button {
      padding: 10px 20px;
      font-size: 16px;
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
    .alert {
      padding: 10px;
      margin-bottom: 15px;
    }
    .success {
      background-color: #d4edda;
      color: #155724;
    }
    .error {
      background-color: #f8d7da;
      color: #721c24;
    }
    canvas {
      border: 1px solid #ccc;
      width: 100%;
      height: 200px;
    }
    
  </style>
</head>
<body>
  <h2>Form Penerimaan Limbah</h2>

  @if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert error">{{ session('error') }}</div>
  @endif

  <form id="form-penerima" action="{{ route('penerima.submit', $serahTerima->uuid) }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Plat nomor awal sebagai referensi (hidden) --}}
    <input type="hidden" id="plat_awal" value="{{ $serahTerima->plat_nomor }}">
    <input type="hidden" name="ttd_penerima" id="ttd_penerima">

    <div>
      <label>Nama Penerima:</label>
      <input type="text" name="nama_penerima" required>
    </div>

    <div>
      <label>Nomor Plat Mobil yang Diterima:</label>
      <input type="text" name="plat_nomor_diterima" id="plat_diterima" required>
    </div>

    <div>
      <label>Tanda Tangan Penerima (tuliskan di bawah ini):</label>
      <canvas id="signature-pad"></canvas>
      <button type="button" onclick="clearSignature()">Hapus Tanda Tangan</button>
    </div>

    <div style="margin-top: 20px;">
      <label>Foto Bukti Limbah:</label>
      <input type="file" name="foto_bukti_limbah" accept="image/*" capture="environment" required>
    </div>

    <button type="submit">Kirim</button>
  </form>

  <script>
  const canvas = document.getElementById('signature-pad');
  const ctx = canvas.getContext('2d');
  let drawing = false;

  // Set ukuran canvas (agar pasti sesuai device)
  function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = 200 * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
  }

  resizeCanvas();
  window.addEventListener("resize", resizeCanvas);

  // Desktop event
  canvas.addEventListener('mousedown', (e) => {
    drawing = true;
    drawMouse(e);
  });

  canvas.addEventListener('mouseup', () => drawing = false);
  canvas.addEventListener('mouseout', () => drawing = false);

  canvas.addEventListener('mousemove', (e) => {
    if (!drawing) return;
    drawMouse(e);
  });

  function drawMouse(e) {
    const rect = canvas.getBoundingClientRect();
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#000';
    ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
    ctx.stroke();
    ctx.beginPath();
    ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
  }

  // Mobile touch
  canvas.addEventListener('touchstart', function(e) {
    e.preventDefault();
    drawing = true;
    const touch = e.touches[0];
    const rect = canvas.getBoundingClientRect();
    ctx.beginPath();
    ctx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
  }, { passive: false });

  canvas.addEventListener('touchmove', function(e) {
    e.preventDefault();
    if (!drawing) return;
    const touch = e.touches[0];
    const rect = canvas.getBoundingClientRect();
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#000';
    ctx.lineTo(touch.clientX - rect.left, touch.clientY - rect.top);
    ctx.stroke();
  }, { passive: false });

  canvas.addEventListener('touchend', function(e) {
    e.preventDefault();
    drawing = false;
    ctx.beginPath();
  }, { passive: false });

  // Bersihkan tanda tangan
  function clearSignature() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }
  window.clearSignature = clearSignature;

  // Submit: validasi plat & ttd
  document.getElementById("form-penerima").addEventListener("submit", function(e) {
    const platAwal = document.getElementById("plat_awal").value.trim().toUpperCase();
    const platDiterima = document.getElementById("plat_diterima").value.trim().toUpperCase();
    if (platAwal !== platDiterima) {
      e.preventDefault();
      alert("Nomor plat mobil tidak cocok dengan data awal!");
      return;
    }

    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const isEmpty = !Array.from(imageData.data).some(channel => channel !== 0);
    if (isEmpty) {
      e.preventDefault();
      alert("Tanda tangan tidak boleh kosong!");
      return;
    }

    const dataURL = canvas.toDataURL();
    document.getElementById('ttd_penerima').value = dataURL;
  });
</script>


</body>
</html>
