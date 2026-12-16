<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumen Belum Terverifikasi - {{ $kelompok->nama_kelompok }}</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            max-width: 560px;
            width: 100%;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 32px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.35);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0 0 12px 0;
            font-size: 22px;
            color: #ffffff;
        }
        p {
            margin: 0 0 20px 0;
            font-size: 14px;
            line-height: 1.6;
            color: #cbd5e1;
        }
        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 12px;
            background: #22d3ee;
            color: #0f172a;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">MENUNGGU VERIFIKASI KEPALA DINAS</div>
        <h1>Dokumen Formulir Belum Dapat Dicetak</h1>
        <p>
            Formulir pendaftaran untuk <strong>{{ $kelompok->nama_kelompok }}</strong>
            (status saat ini: <strong>{{ $riwayat?->status_pengajuan ?? 'Belum Diproses' }}</strong>)
            belum dapat dicetak sebelum diverifikasi dan disetujui oleh <strong>Kepala Dinas</strong>.
        </p>
        <a href="{{ url('/cek-status') }}" class="btn">Cek Status Pendaftaran &rarr;</a>
    </div>
</body>
</html>
