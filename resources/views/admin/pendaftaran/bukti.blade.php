<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 40px; }
        .paper { background: white; padding: 50px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
        .header { border-bottom: 3px solid #0d6efd; padding-bottom: 20px; margin-bottom: 30px; }
        .data-table { width: 100%; margin-bottom: 30px; }
        .data-table th { width: 30%; color: #6c757d; font-weight: 600; padding: 10px 0; vertical-align: top; }
        .data-table td { padding: 10px 0; }
        @media print { body { background: white; padding: 0; } .paper { box-shadow: none; padding: 20px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="paper">
        <div class="header text-center">
            <h1 class="fw-bold text-primary">BUKTI REGISTRASI</h1>
            <p class="text-muted">Klinik Medika Rawat Jalan</p>
        </div>

        <table class="data-table">
            <tr><th>No. Registrasi</th><td>: <strong class="text-primary font-monospace">{{ $pendaftaran->nomor_registrasi }}</strong></td></tr>
            <tr><th>Nama Pasien</th><td>: {{ $pendaftaran->pasien->nama_pasien }}</td></tr>
            <tr><th>No. Rekam Medis</th><td>: {{ $pendaftaran->pasien->no_rm }}</td></tr>
            <tr><th>Poliklinik</th><td>: {{ $pendaftaran->poli->nama_poli }}</td></tr>
            <tr><th>Dokter</th><td>: {{ $pendaftaran->dokter->nama_dokter }}</td></tr>
            <tr><th>Tanggal</th><td>: {{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->format('d F Y') }}</td></tr>
            
            <tr>
                <th>Jenis Pembayaran</th>
                <td>: 
                    @if($pendaftaran->jenis_pembayaran === 'BPJS')
                        <span class="badge bg-success text-uppercase fw-bold px-2 py-1" style="font-size: 0.85rem;">BPJS Kesehatan</span>
                    @else
                        <span class="badge bg-secondary text-uppercase fw-bold px-2 py-1" style="font-size: 0.85rem;">Tunai (Umum)</span>
                    @endif
                </td>
            </tr>
        </table>

        <div class="alert alert-info small">
            <strong>Catatan:</strong> Silakan tunjukkan bukti ini kepada petugas poli. Harap datang 15 menit sebelum jadwal.
        </div>
    </div>
</body>
</html>