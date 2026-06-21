<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        /* Modern Font & Base Styling */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 13px; color: #333; line-height: 1.5; }
        
        /* Header Section */
        .header { text-align: center; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { color: #2c3e50; margin: 0; text-transform: uppercase; letter-spacing: 1px; }
        .header p { color: #7f8c8d; font-size: 12px; margin: 5px 0 0; }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8f9fa; color: #2c3e50; font-weight: bold; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; }
        th, td { border: 1px solid #dfe6e9; padding: 10px 8px; text-align: left; }
        
        /* Zebra Striping for Readability */
        tbody tr:nth-child(even) { background-color: #fcfcfc; }
        
        /* Helpers */
        .text-center { text-align: center; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; background: #e1f5fe; color: #0277bd; }
        
        /* Footer/Timestamp */
        .footer { margin-top: 30px; font-size: 10px; color: #95a5a6; text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Administrasi Rawat Jalan</h2>
        <p>Periode: <strong>{{ \Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d F Y') }}</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th>No. Reg</th>
                <th>Tanggal</th>
                <th>Nama Pasien</th>
                <th>Penjamin</th>
                <th>Poliklinik</th>
                <th>Dokter</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $index => $lap)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td style="font-family: monospace;">{{ $lap->nomor_registrasi }}</td>
                <td>{{ \Carbon\Carbon::parse($lap->tanggal_daftar)->format('d-m-Y') }}</td>
                <td style="font-weight: 500;">{{ $lap->pasien->nama_pasien }}</td>
                <td class="text-center">
                    <span class="badge">{{ $lap->pasien->jenis_pasien }}</span>
                </td>
                <td>{{ $lap->poli->nama_poli }}</td>
                <td>{{ $lap->dokter->nama_dokter }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>