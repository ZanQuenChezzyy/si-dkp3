<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran Pokdakan - {{ $kelompok->nama_kelompok }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            background: #f1f5f9;
            margin: 0;
            padding: 24px 16px;
            line-height: 1.45;
        }
        .toolbar {
            max-width: 210mm;
            margin: 0 auto 16px auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary {
            background: #0284c7;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #0369a1;
        }
        .btn-success {
            background: #059669;
            color: #ffffff;
        }
        .btn-success:hover {
            background: #047857;
        }
        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            background: #f8fafc;
        }
        .sheet {
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 18mm 16mm;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            border-radius: 6px;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #0f172a;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .kop .pemkot {
            font-size: 14pt;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .kop .dinas {
            font-size: 15pt;
            font-weight: 800;
            margin: 2px 0 4px 0;
            text-transform: uppercase;
        }
        .kop .sub {
            font-size: 10pt;
            color: #334155;
            margin: 0;
        }
        .doc-title {
            text-align: center;
            margin: 16px 0 20px 0;
        }
        .doc-title h1 {
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 4px 0;
        }
        .doc-title p {
            font-size: 10pt;
            margin: 0;
            color: #334155;
        }
        .section-title {
            font-size: 11pt;
            font-weight: 700;
            text-transform: uppercase;
            background: #f1f5f9;
            border-left: 4px solid #0f172a;
            padding: 5px 10px;
            margin: 18px 0 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        table.info-table td {
            padding: 4px 6px;
            vertical-align: top;
        }
        table.info-table td.label {
            width: 34%;
            font-weight: 600;
        }
        table.info-table td.sep {
            width: 2%;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #334155;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data-table th {
            background: #e2e8f0;
            font-weight: 700;
            text-align: left;
        }
        table.data-table tfoot td {
            font-weight: 700;
            background: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .kusuka-box {
            border: 1.5px solid #0f172a;
            background: #f8fafc;
            padding: 12px 14px;
            margin-top: 8px;
        }
        .signatures {
            margin-top: 34px;
            display: flex;
            justify-content: flex-end;
            font-size: 10pt;
            page-break-inside: avoid;
        }
        .sig-block {
            width: 300px;
            text-align: center;
        }
        .qr-wrapper {
            margin: 12px auto;
            display: inline-flex;
            padding: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
        }
        .qr-caption {
            font-size: 8.5pt;
            color: #334155;
            margin: 4px 0 0 0;
            line-height: 1.35;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .sheet {
                box-shadow: none;
                border-radius: 0;
                padding: 10mm 12mm;
                min-height: auto;
                max-width: none;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @auth
                <a href="{{ route('pokdakan.export-single-excel', $kelompok) }}" class="btn btn-success">
                    Unduh Excel (.xlsx)
                </a>
            @endauth
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="sheet">
        <!-- Kop Surat Resmi -->
        <div class="kop">
            <p class="pemkot">PEMERINTAH KOTA BONTANG</p>
            <p class="dinas">DINAS KETAHANAN PANGAN, PERIKANAN, DAN PERTANIAN</p>
            <p class="sub">Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang</p>
        </div>

        <div class="doc-title">
            <h1>Formulir Pendaftaran Pokdakan</h1>
            <p>
                Nomor Registrasi / SK: <strong>{{ $kelompok->no_registrasi ?: ($riwayat?->nomor_sk ?: 'Belum Terbit') }}</strong>
            </p>
        </div>

        <!-- Bagian A: Identitas Kelompok -->
        <div class="section-title">A. Identitas Kelompok</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Kelompok (Pokdakan)</td>
                <td class="sep">:</td>
                <td><strong>{{ $kelompok->nama_kelompok }}</strong></td>
            </tr>
            <tr>
                <td class="label">Bidang Usaha</td>
                <td class="sep">:</td>
                <td>{{ $kelompok->bidang_usaha ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Usaha / Komoditas Utama</td>
                <td class="sep">:</td>
                <td>{{ $kelompok->jenis_usaha ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Didirikan</td>
                <td class="sep">:</td>
                <td>{{ $kelompok->tanggal_didirikan ? $kelompok->tanggal_didirikan->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat Sekretariat</td>
                <td class="sep">:</td>
                <td>
                    {{ $kelompok->alamat_sekretariat ?: '-' }}
                    @if($kelompok->rt)
                        , RT {{ $kelompok->rt }}
                    @endif
                    @if($kelompok->kelurahan)
                        , Kel. {{ $kelompok->kelurahan }}
                    @endif
                    @if($kelompok->kecamatan)
                        , Kec. {{ $kelompok->kecamatan }}
                    @endif
                    , Kota {{ $kelompok->kota ?: 'Bontang' }}
                </td>
            </tr>
            <tr>
                <td class="label">Status Pendaftaran / Kelompok</td>
                <td class="sep">:</td>
                <td>
                    {{ $riwayat?->status_pengajuan ?: '-' }} / {{ $kelompok->status ?: 'Aktif' }}
                </td>
            </tr>
            <tr>
                <td class="label">Tanggal Pengajuan</td>
                <td class="sep">:</td>
                <td>{{ $riwayat?->tanggal_pengajuan ? $riwayat->tanggal_pengajuan->format('d F Y') : $kelompok->created_at?->format('d F Y') }}</td>
            </tr>
        </table>

        <!-- Bagian B: Daftar Pengurus & Anggota -->
        <div class="section-title">B. Daftar Pengurus &amp; Anggota</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 21%;">Nama Lengkap</th>
                    <th style="width: 17%;">NIK</th>
                    <th style="width: 15%;">No. BPJS</th>
                    <th style="width: 14%;">Jabatan</th>
                    <th style="width: 12%;">No. HP</th>
                    <th style="width: 16%;">Alamat Domisili</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelompok->anggota_kelompoks as $index => $anggota)
                    @php
                        $pelaku = $anggota->pelaku_usaha;
                        $jabatan = $pelaku?->jabatanProfesi?->nama_profesi ?: ($anggota->jabatan ?: ($pelaku?->getRawOriginal('profesi') ?: '-'));
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $pelaku?->nama ?: '-' }}</td>
                        <td>{{ $pelaku?->nik ?: '-' }}</td>
                        <td>{{ $pelaku?->no_bpjs_ketenagakerjaan ?: '-' }}</td>
                        <td>{{ $jabatan }}</td>
                        <td>{{ $pelaku?->no_hp ?: '-' }}</td>
                        <td>
                            {{ $pelaku?->alamat_jalan ?: '-' }}
                            @if($pelaku?->rt) RT {{ $pelaku->rt }} @endif
                            @if($pelaku?->kelurahan) Kel. {{ $pelaku->kelurahan }} @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data pengurus / anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Bagian C: Daftar Luasan Kolam Budidaya -->
        <div class="section-title">C. Daftar Luasan Kolam Budidaya</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 6%;">No</th>
                    <th style="width: 28%;">Nama Kolam</th>
                    <th class="text-right" style="width: 18%;">Luas Kolam (m&sup2;)</th>
                    <th style="width: 24%;">Komoditas Budidaya</th>
                    <th class="text-right" style="width: 24%;">Rata-rata Produksi / Bulan (kg)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelompok->kolam_budidayas as $index => $kolam)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $kolam->nama_kolam }}</td>
                        <td class="text-right">{{ number_format((float) $kolam->luas_kolam, 2, ',', '.') }}</td>
                        <td>{{ $kolam->komoditas_budidaya ?: '-' }}</td>
                        <td class="text-right">{{ number_format((float) $kolam->rata_rata_produksi_per_bulan, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data luasan kolam budidaya.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($kelompok->kolam_budidayas->isNotEmpty())
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right">Total</td>
                        <td class="text-right">{{ number_format($totalLuasKolam, 2, ',', '.') }} m&sup2;</td>
                        <td></td>
                        <td class="text-right">{{ number_format($totalProduksiBulanan, 2, ',', '.') }} kg</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <!-- Bagian D: Hasil Akhir & Kartu KUSUKA -->
        <div class="section-title">D. Hasil Akhir &amp; Kartu KUSUKA</div>
        <div class="kusuka-box">
            <table class="info-table">
                <tr>
                    <td class="label">Nomor SK Registrasi</td>
                    <td class="sep">:</td>
                    <td><strong>{{ $riwayat?->nomor_sk ?: ($kelompok->no_registrasi ?: 'Belum diterbitkan') }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Tanggal Pengesahan SK</td>
                    <td class="sep">:</td>
                    <td>{{ $kelompok->tanggal_pengesahan ? $kelompok->tanggal_pengesahan->format('d F Y') : ($riwayat?->tanggal_ttd_kadis?->format('d F Y') ?: '-') }}</td>
                </tr>
                <tr>
                    <td class="label">Nomor Kartu KUSUKA</td>
                    <td class="sep">:</td>
                    <td><strong>{{ $nomorKartuKusuka ?: 'Belum diterbitkan' }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Berkas Kartu KUSUKA</td>
                    <td class="sep">:</td>
                    <td>{{ $riwayat?->berkas_kartu_kusuka ? 'Terlampir (Resmi Diterbitkan)' : 'Belum Terlampir' }}</td>
                </tr>
                <tr>
                    <td class="label">Kelengkapan Dokumen Legalitas</td>
                    <td class="sep">:</td>
                    <td>
                        Berita Acara ({{ $riwayat?->berkas_berita_acara ? 'Ada' : '-' }}),
                        SK Kelurahan ({{ $riwayat?->berkas_sk_kelurahan ? 'Ada' : '-' }}),
                        Surat Keterangan Usaha ({{ $riwayat?->berkas_keterangan_usaha ? 'Ada' : '-' }}),
                        Profil &amp; Dokumentasi ({{ $riwayat?->berkas_profil_dokumentasi ? 'Ada' : '-' }})
                    </td>
                </tr>
            </table>
        </div>

        <!-- Tanda Tangan Barcode Resmi Kepala Dinas (Tanpa Tanda Tangan Ketua Kelompok) -->
        <div class="signatures">
            <div class="sig-block">
                <p style="margin: 0 0 4px 0;">Bontang, {{ $tanggalPengesahan }}</p>
                <p style="margin: 0;"><strong>Kepala Dinas Ketahanan Pangan,<br>Perikanan, dan Pertanian Kota Bontang</strong></p>
                <div class="qr-wrapper" title="{{ $verificationText }}">
                    {!! $qrCodeSvg !!}
                </div>
                <p class="qr-caption">
                    <strong>Terverifikasi &amp; Disetujui Elektronik</strong><br>
                    Scan barcode untuk melihat bukti keabsahan dokumen resmi dari Kepala Dinas.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
