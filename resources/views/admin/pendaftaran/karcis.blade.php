<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 10px; width: 220px; }
        .karcis-box { border: 1px dashed #333; padding: 15px; text-align: center; }
        h2 { margin: 0; font-size: 18px; color: #2c3e50; }
        .antrian { font-size: 50px; font-weight: 800; color: #27ae60; margin: 10px 0; }
        .info { font-size: 12px; margin-bottom: 5px; }
        .footer { font-size: 10px; margin-top: 15px; border-top: 1px solid #ccc; padding-top: 5px; }
    </style>
</head>
<body onload="window.print()">
    <div class="karcis-box">
        <h2>KLINIK MEDIKA</h2>
        <div class="antrian">{{ $pendaftaran->nomor_antrian }}</div>
        <div class="info"><strong>{{ $pendaftaran->poli->nama_poli }}</strong></div>
        <div class="info">{{ $pendaftaran->pasien->nama_pasien }}</div>
        <div class="footer">{{ date('d M Y, H:i') }} | Semoga Lekas Sembuh</div>
    </div>
</body>
</html>