<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Limbah B3</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2, .header h4 {
            margin: 0;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 12px;
        }
        .ttd {
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .ttd .kolom {
            width: 40%;
            text-align: center;
        }
        .note {
            margin-top: 40px;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN PENGANGKUTAN LIMBAH B3</h2>
        <h4>Periode: {{ $periode ?? 'Juli - Agustus 2025' }}</h4>
    </div>

    <div class="info">
        <strong>Nama Fasilitas:</strong> {{ $namaFasilitas ?? 'Rumah Sakit Daerah Majalaya' }}<br>
        <strong>Alamat:</strong> {{ $alamat ?? 'Jl. Cipaku No.87, Cipaku, Kec. Paseh, Kabupaten Bandung, Jawa Barat 40383' }}<br>
        <strong>No. Izin Limbah B3:</strong> {{ $izin ?? '-' }}<br>
        <strong>No. Dokumen Lingkungan:</strong> {{ $dokumenLingkungan ?? '-' }}<br>
        <strong>Penanggung Jawab:</strong> {{ $penanggungJawab ?? '-' }}<br>
        <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Limbah</th>
                <th>Kode Limbah</th>
                <th>Kategori</th>
                <th>Unit Sumber</th>
                <th>Jumlah (kg)</th>
                <th>Tgl. Pengemasan</th>
                <th>Tgl. Pengangkutan</th>
                <th>Penerima</th>
            </tr>
        </thead>
        <tbody>
            @foreach($limbah as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_limbah }}</td>
                    <td>{{ $item->referensi_limbah->kode_limbah ?? '-' }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>{{ $item->jumlah ?? '-' }}</td>
                    <td>{{ $item->tgl_pengemasan ? \Carbon\Carbon::parse($item->tgl_pengemasan)->format('d/m/Y') : '-' }}</td>
                    <td>{{ optional($item->pengangkutan->first())->tanggal_pengangkutan ? \Carbon\Carbon::parse($item->pengangkutan->first()->tanggal_pengangkutan)->format('d/m/Y') : '-' }}</td>
                    <td>{{ optional($item->pengangkutan->first())->nama_penerima ?? '-' }}</td>

                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        Dokumen ini merupakan bukti formal bahwa limbah B3 telah ditangani dan disalurkan sesuai dengan prosedur serta peraturan perundang-undangan yang berlaku, serta tidak dibuang di lokasi yang tidak semestinya.
    </div>

    <table style="width: 100%; margin-top: 60px; text-align: center; border: none;">
    <tr>
        <td style="border: none;">
            Mengetahui,<br>
            Kepala Fasilitas<br><br><br><br>
            <strong>{{ $kepalaFasilitas ?? 'Nama Kepala' }}</strong>
        </td>
        <td style="border: none;">
            Petugas Pengelola Limbah<br><br><br><br>
            <strong>{{ $petugas ?? 'Nama Petugas' }}</strong>
        </td>
    </tr>
</table>

</body>
</html>
