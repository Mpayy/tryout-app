<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        /* ─── Reset & Base ─────────────────────────── */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1e1b4b;
            background: #ffffff;
            padding: 32px 36px;
        }

        /* ─── Header ───────────────────────────────── */
        .header {
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 3px solid #4f46e5;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-icon {
            width: 30px;
            height: 30px;
            background: #4f46e5;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon span {
            color: #ffffff;
            font-weight: bold;
            font-size: 13px;
        }

        .brand-name {
            font-size: 13px;
            font-weight: bold;
            color: #4f46e5;
            letter-spacing: -0.3px;
        }

        .header-meta {
            text-align: right;
            font-size: 9.5px;
            color: #6b7280;
            line-height: 1.6;
        }

        .header-title {
            margin-top: 14px;
        }

        .header-title h1 {
            font-size: 17px;
            font-weight: bold;
            color: #1e1b4b;
            letter-spacing: -0.3px;
        }

        .header-title p {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        /* ─── Info Paket ────────────────────────────── */
        .info-bar {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 18px;
            display: flex;
            gap: 32px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-item .lbl {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: bold;
            color: #818cf8;
        }

        .info-item .val {
            font-size: 11px;
            font-weight: bold;
            color: #1e1b4b;
        }

        /* ─── Stat Boxes (Ramah PDF v2) ────────────────────────────── */
        .stat-row {
            display: block;
            width: 100%;
            margin-bottom: 5px;
            /* Diperkecil jarak antar barisnya biar hemat tempat */
            clear: both;
        }

        .stat-box {
            display: inline-block;
            /* Pakai inline-block, haram pakai flex di PDF versi ini */
            vertical-align: top;
            border-radius: 6px;
            padding: 6px 4px;
            /* Padding diperkecil agar box-nya tidak gemuk */
            text-align: center;
            border: 1px solid #e0e7ff;
            background: #f5f7ff;
        }

        /* Ukuran kalau isinya 3 kolom sejajar */
        .col-3 {
            width: 30.5%;
            margin-right: 1.5%;
        }

        /* Ukuran khusus box terakhir di baris 1 & 2 biar gak jebol ke bawah */
        .stat-row .stat-box:last-child {
            margin-right: 0;
        }

        /* Ukuran baris ketiga (persentase) dibuat full memanjang */
        .col-full {
            width: 98.5%;
        }

        .stat-box .val {
            font-size: 18px;
            /* Dikecilkan dari 22px ke 18px biar space-nya padat */
            font-weight: bold;
            line-height: 1;
            color: #1e1b4b;
        }

        .stat-box .lbl {
            font-size: 8px;
            /* Dikecilkan dikit */
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-top: 2px;
        }

        /* ─── Table ─────────────────────────────────── */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #6b7280;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #4f46e5;
        }

        thead th {
            padding: 8px 9px;
            text-align: left;
            font-size: 9.5px;
            font-weight: bold;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        thead th.center {
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        tbody tr.tdk-lulus {
            background: #fff7f7;
        }

        tbody tr.tdk-lulus:nth-child(even) {
            background: #fff1f1;
        }

        tbody td {
            padding: 7px 9px;
            font-size: 10.5px;
            color: #374151;
        }

        tbody td.center {
            text-align: center;
        }

        .badge-medal {
            display: inline-block;
            width: 20px;
            height: 20px;
            line-height: 14px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
            color: #fff;
            font-size: 11px;
            vertical-align: middle;
        }

        .gold {
            background-color: #FFD700;
            color: #000;
        }

        /* Emas */
        .silver {
            background-color: #C0C0C0;
            color: #000;
        }

        /* Perak */
        .bronze {
            background-color: #CD7F32;
            color: #fff;
        }

        /* Perunggu */

        .rank-number {
            font-size: 10.5px;
            font-weight: bold;
            color: #6b7280;
        }

        /* ─── Badge ──────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 8.5px;
            font-weight: bold;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .badge-lulus {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .badge-gagal {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* ─── Footer ─────────────────────────────────── */
        .footer {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9px;
            color: #9ca3af;
        }

        .footer-left {
            font-style: italic;
        }
    </style>
</head>

<body>

    {{-- ═══════════ HEADER ═══════════ --}}
    <div class="header">
        <div class="header-top">
            <div class="header-brand">
                <div class="brand-icon"><span>T</span></div>
                <span class="brand-name">{{ config('app.name', 'Tryout App') }}</span>
            </div>
            <div class="header-meta">
                Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB<br>
                Dicetak oleh: {{ Auth::user()->name ?? '—' }}
            </div>
        </div>
        <div class="header-title">
            <h1>Rekap Hasil Ujian</h1>
            <p>Dokumen resmi hasil dan peringkat peserta ujian</p>
        </div>
    </div>

    {{-- ═══════════ INFO PAKET ═══════════ --}}
    <div class="info-bar">
        <div class="info-item">
            <span class="lbl">Nama Paket</span>
            <span class="val">{{ $paket->nama }}</span>
        </div>
        <div class="info-item">
            <span class="lbl">Mata Pelajaran</span>
            <span class="val">{{ $paket->mataPelajaran->nama ?? '—' }}</span>
        </div>
        @if(isset($isAdmin) && $isAdmin)
            <div class="info-item">
                <span class="lbl">Guru</span>
                <span class="val">{{ $paket->guru->name ?? '—' }}</span>
            </div>
        @endif
        <div class="info-item">
            <span class="lbl">Periode</span>
            <span class="val">
                {{ \Carbon\Carbon::parse($paket->tanggal_mulai)->format('d M Y') }}
                — {{ \Carbon\Carbon::parse($paket->tanggal_selesai)->format('d M Y') }}
            </span>
        </div>
        <div class="info-item">
            <span class="lbl">Durasi</span>
            <span class="val">{{ $paket->durasi }} Menit</span>
        </div>
    </div>

    {{-- ═══════════ STATISTIK ═══════════ --}}
    <div class="stat-row">
        <div class="stat-box col-3">
            <div class="val">{{ $statistik['total_peserta'] }}</div>
            <div class="lbl">Peserta</div>
        </div>
        <div class="stat-box col-3">
            <div class="val" style="color: #065f46">{{ $statistik['total_lulus'] }}</div>
            <div class="lbl">Lulus</div>
        </div>
        <div class="stat-box col-3">
            <div class="val" style="color: #991b1b">{{ $statistik['total_tidak_lulus'] }}</div>
            <div class="lbl">Tidak Lulus</div>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-box col-3">
            <div class="val" style="color: #4f46e5">{{ $statistik['rata_rata'] }}</div>
            <div class="lbl">Rata-rata</div>
        </div>
        <div class="stat-box col-3">
            <div class="val" style="color: #065f46">{{ $statistik['nilai_tertinggi'] }}</div>
            <div class="lbl">Tertinggi</div>
        </div>
        <div class="stat-box col-3">
            <div class="val" style="color: #991b1b">{{ $statistik['nilai_terendah'] }}</div>
            <div class="lbl">Terendah</div>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-box col-full">
            <div class="val" style="color: {{ $statistik['pct_lulus'] >= 75 ? '#065f46' : '#991b1b' }}">
                {{ $statistik['pct_lulus'] }}%
            </div>
            <div class="lbl">% Kelulusan Utama</div>
        </div>
    </div>

    {{-- ═══════════ TABEL PERINGKAT ═══════════ --}}
    <div class="section-title">Peringkat Peserta</div>

    <table>
        <thead>
            <tr>
                <th style="width: 26px">No</th>
                <th class="center" style="width: 36px">Rank</th>
                <th>Nama Siswa</th>
                <th style="width: 80px">NIS</th>
                <th style="width: 90px">Kelas</th>
                <th class="center" style="width: 48px">Nilai</th>
                <th class="center" style="width: 72px">Status</th>
                <th class="center" style="width: 56px">Durasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ranking as $sesi)
                <tr class="{{ $sesi->lulus ? 'lulus' : 'tdk-lulus' }}">
                    <td style="color: #9ca3af; font-size: 9.5px">{{ $loop->iteration }}</td>

                    <td class="center">
                        @if($sesi->ranking === 1)
                            <span class="badge-medal gold">1</span>
                        @elseif($sesi->ranking === 2)
                            <span class="badge-medal silver">2</span>
                        @elseif($sesi->ranking === 3)
                            <span class="badge-medal bronze">3</span>
                        @else
                            <span class="rank-number">{{ $sesi->ranking }}</span>
                        @endif
                    </td>

                    <td style="font-weight: bold; color: #111827">{{ $sesi->siswa->name }}</td>

                    <td style="font-family: monospace; font-size: 10px; color: #6b7280">
                        {{ $sesi->siswa->profileSiswa->nis ?? '—' }}
                    </td>

                    <td>{{ $sesi->siswa->profileSiswa->kelas->nama ?? '—' }}</td>

                    <td class="center" style="font-weight: bold; font-size: 12px;
                                                color: {{ $sesi->nilai >= 75 ? '#065f46' : '#991b1b' }}">
                        {{ number_format($sesi->nilai, 1) }}
                    </td>

                    <td class="center">
                        <span class="{{ $sesi->lulus ? 'badge-lulus' : 'badge-gagal' }} badge">
                            {{ $sesi->lulus ? 'Lulus' : 'Tidak Lulus' }}
                        </span>
                    </td>

                    <td class="center" style="color: #6b7280; font-size: 10px">
                        {{ $sesi->durasi_menit ? $sesi->durasi_menit . ' mnt' : '—' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ═══════════ FOOTER ═══════════ --}}
    <div class="footer">
        <span class="footer-left">
            Dokumen ini digenerate otomatis oleh sistem — {{ config('app.name') }}
        </span>
        <span>
            Total {{ $ranking->count() }} peserta &nbsp;·&nbsp;
            KKM 75 &nbsp;·&nbsp;
            {{ now()->format('d/m/Y H:i') }}
        </span>
    </div>

</body>

</html>