@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .dashboard-page {
        display: grid;
        gap: 20px;
    }

    .welcome-block h2 {
        margin: 0;
        color: #10192f;
        font-size: 22px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: 0;
    }

    .welcome-block p {
        margin: 7px 0 0;
        color: #4f617b;
        font-size: 13px;
        line-height: 1.4;
        font-weight: 500;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 373px;
        gap: 22px;
        align-items: start;
    }

    .main-column,
    .side-column {
        display: grid;
        gap: 22px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .stat-card,
    .panel {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(16, 35, 64, 0.03);
    }

    .stat-card {
        min-height: 101px;
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 21px 20px;
    }

    .stat-card.blue {
        border-color: #bfd8f6;
        background: linear-gradient(135deg, #ffffff 0%, #edf6ff 100%);
    }

    .stat-card.amber {
        border-color: #eadfbf;
        background: linear-gradient(135deg, #ffffff 0%, #fff7e8 100%);
    }

    .stat-card.green {
        border-color: #c9ead6;
        background: linear-gradient(135deg, #ffffff 0%, #eefbf3 100%);
    }

    .stat-card.purple {
        border-color: #ded3f3;
        background: linear-gradient(135deg, #ffffff 0%, #f6f1ff 100%);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        flex: 0 0 auto;
    }

    .stat-copy small {
        display: block;
        color: #37445d;
        font-size: 11px;
        line-height: 1.2;
        font-weight: 800;
        text-transform: uppercase;
    }

    .stat-copy strong {
        display: block;
        margin-top: 8px;
        color: #11192f;
        font-size: 22px;
        line-height: 1;
        font-weight: 800;
    }

    .stat-copy span {
        display: block;
        margin-top: 9px;
        color: #3f4f68;
        font-size: 12px;
        line-height: 1.2;
        font-weight: 500;
    }

    .content-two {
        display: grid;
        grid-template-columns: 1fr 1.41fr;
        gap: 22px;
    }

    .panel {
        padding: 18px 18px 16px;
    }

    .panel-title {
        margin: 0 0 15px;
        color: #111a31;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 800;
    }

    .upload-box {
        min-height: 258px;
        display: grid;
        place-items: center;
        border: 1.5px dashed #bfc9d8;
        border-radius: 8px;
        text-align: center;
    }

    .upload-inner svg {
        width: 62px;
        height: 62px;
        color: #66a7ff;
    }

    .upload-inner strong {
        display: block;
        margin-top: 12px;
        color: #22304a;
        font-size: 14px;
        font-weight: 700;
    }

    .upload-inner span {
        display: block;
        margin-top: 12px;
        color: #7a8699;
        font-size: 11px;
    }

    .primary-button {
        min-width: 120px;
        height: 36px;
        margin-top: 13px;
        border: 0;
        border-radius: 7px;
        color: #ffffff;
        background: linear-gradient(180deg, #0764dc 0%, #0055c8 100%);
        box-shadow: 0 8px 18px rgba(0, 91, 205, 0.18);
        font-size: 12px;
        font-weight: 800;
    }

    .upload-note {
        margin-top: 22px !important;
        color: #606d81 !important;
        line-height: 1.6;
    }

    .number-card {
        border: 1px solid #e0e7f0;
        border-radius: 8px;
        padding: 12px 12px 10px;
        background: #ffffff;
    }

    .number-card + .number-card {
        margin-top: 13px;
    }

    .number-title {
        margin: 0;
        color: #005fe0;
        font-size: 14px;
        line-height: 1.2;
        font-weight: 800;
    }

    .number-meta {
        margin: 8px 0 0;
        color: #26334d;
        font-size: 11px;
        line-height: 1.45;
        font-weight: 500;
    }

    .number-meta strong,
    .example-code {
        color: #0b54be;
        font-weight: 800;
    }

    .code-flow {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: minmax(74px, 1fr);
        align-items: stretch;
        gap: 6px;
        margin-top: 10px;
    }

    .code-token {
        min-height: 45px;
        display: grid;
        place-items: center;
        border: 1px solid #e3e9f2;
        border-radius: 7px;
        background: #ffffff;
        text-align: center;
        position: relative;
    }

    .code-token:not(:last-child)::after {
        content: '>';
        position: absolute;
        right: -7px;
        top: 50%;
        z-index: 1;
        transform: translateY(-50%);
        color: #c9d2de;
        font-size: 11px;
        font-weight: 800;
    }

    .code-token strong {
        display: block;
        color: #015bd0;
        font-size: 12px;
        line-height: 1;
        font-weight: 800;
    }

    .code-token span {
        display: block;
        margin-top: 7px;
        color: #526078;
        font-size: 9px;
        line-height: 1;
        font-weight: 600;
    }

    .code-token.hot strong {
        color: #ff4b42;
    }

    .code-token.teal strong {
        color: #00a37a;
    }

    .code-token.orange strong {
        color: #f39a00;
    }

    .status-panel {
        min-height: 210px;
    }

    .donut-row {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 12px 5px 9px;
    }

    .donut {
        width: 122px;
        height: 122px;
        flex: 0 0 auto;
        border-radius: 50%;
        background: conic-gradient(#17a959 0 65%, #20b863 65% 90%, #f5a313 90% 100%);
        display: grid;
        place-items: center;
        box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.02);
    }

    .donut::after {
        content: '';
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #ffffff;
    }

    .legend {
        display: grid;
        gap: 22px;
        flex: 1;
    }

    .legend-row {
        display: grid;
        grid-template-columns: 14px 1fr auto;
        gap: 11px;
        align-items: center;
        color: #11192f;
        font-size: 12px;
        font-weight: 700;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
    }

    .legend-dot.green {
        background: #18ad5c;
    }

    .legend-dot.orange {
        background: #f5a313;
    }

    .search-panel {
        min-height: 194px;
    }

    .search-control {
        width: 100%;
        height: 38px;
        border: 1px solid #dce3ee;
        border-radius: 7px;
        color: #11192f;
        background: #ffffff;
        padding: 0 12px;
        font-size: 12px;
        font-weight: 600;
        outline: none;
    }

    .search-box {
        display: flex;
        height: 38px;
        margin-top: 11px;
        border: 1px solid #dce3ee;
        border-radius: 7px;
        overflow: hidden;
        background: #ffffff;
    }

    .search-box input {
        min-width: 0;
        flex: 1;
        border: 0;
        outline: none;
        padding: 0 12px;
        color: #2f3a50;
        font-size: 12px;
    }

    .search-box input::placeholder {
        color: #9ba7ba;
    }

    .search-submit {
        width: 42px;
        display: grid;
        place-items: center;
        border: 0;
        color: #17243d;
        background: #e8ebf0;
    }

    .search-submit svg {
        width: 18px;
        height: 18px;
    }

    .inline-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-top: 14px;
        color: #005fdb;
        font-size: 12px;
        font-weight: 800;
    }

    .inline-link svg {
        width: 13px;
        height: 13px;
    }

    .document-table-panel {
        padding: 18px 16px 13px;
    }

    .document-table {
        width: 100%;
        border-collapse: collapse;
        color: #17223a;
        font-size: 11px;
    }

    .document-table thead {
        background: #f7f8fa;
    }

    .document-table th,
    .document-table td {
        height: 43px;
        padding: 0 12px;
        border-bottom: 1px solid #edf1f6;
        text-align: left;
        white-space: nowrap;
    }

    .document-table th {
        color: #27344b;
        font-size: 11px;
        font-weight: 800;
    }

    .document-table td {
        color: #1c2940;
        font-weight: 600;
    }

    .doc-icon {
        width: 18px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 3px;
        color: #ffffff;
        font-size: 6px;
        line-height: 1;
        font-weight: 800;
    }

    .doc-icon.pdf {
        background: #ef3939;
    }

    .doc-icon.xls {
        background: #16a365;
    }

    .doc-icon.doc {
        background: #2876df;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 63px;
        height: 26px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-pill.approved {
        color: #10a657;
        background: #dff8e9;
    }

    .status-pill.pending {
        color: #f39a00;
        background: #fff1d6;
    }

    .eye-button {
        width: 36px;
        height: 26px;
        display: grid;
        place-items: center;
        border: 1px solid #dce3ee;
        border-radius: 6px;
        color: #526078;
        background: #ffffff;
    }

    .eye-button svg {
        width: 16px;
        height: 16px;
    }

    .task-panel {
        padding: 15px 15px 14px;
    }

    .task-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 5px;
        margin-bottom: 13px;
    }

    .summary-tile {
        min-height: 51px;
        display: grid;
        grid-template-columns: 21px 1fr;
        gap: 6px;
        align-items: center;
        padding: 8px;
        border: 1px solid #e6ebf2;
        border-radius: 7px;
        background: #ffffff;
    }

    .summary-tile svg {
        width: 20px;
        height: 20px;
    }

    .summary-tile span {
        display: block;
        color: #17243d;
        font-size: 9px;
        line-height: 1.1;
        font-weight: 700;
    }

    .summary-tile strong {
        display: block;
        margin-top: 3px;
        color: #11192f;
        font-size: 18px;
        line-height: 1;
        font-weight: 800;
    }

    .task-list {
        display: grid;
        gap: 9px;
    }

    .task-item {
        display: grid;
        grid-template-columns: 18px minmax(0, 1fr) 43px 58px 54px;
        gap: 9px;
        align-items: center;
    }

    .task-title {
        margin: 0;
        color: #162139;
        font-size: 10px;
        line-height: 1.2;
        font-weight: 800;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .task-desc {
        margin: 3px 0 0;
        color: #4c5a70;
        font-size: 9px;
        line-height: 1.15;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .task-origin {
        color: #17243d;
        font-size: 10px;
        font-weight: 700;
        text-align: center;
    }

    .task-badge {
        min-width: 49px;
        height: 26px;
        display: inline-grid;
        place-items: center;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
    }

    .task-badge.pending {
        color: #f39a00;
        background: #fff1d6;
    }

    .task-badge.revision {
        color: #0069dc;
        background: #e8f2ff;
    }

    .task-badge.urgent {
        color: #ed3434;
        background: #ffe8e8;
    }

    .review-button {
        height: 27px;
        border: 1px solid #0b6cea;
        border-radius: 5px;
        color: #0864d8;
        background: #ffffff;
        font-size: 10px;
        font-weight: 800;
    }

    @media (max-width: 1400px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .side-column {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .task-panel {
            grid-column: span 3;
        }
    }

    @media (max-width: 980px) {
        .stats-grid,
        .content-two,
        .side-column {
            grid-template-columns: 1fr;
        }

        .task-panel {
            grid-column: auto;
        }

        .task-item {
            grid-template-columns: 18px minmax(0, 1fr);
        }

        .task-origin,
        .task-badge,
        .review-button {
            margin-left: 27px;
        }
    }
</style>
@endpush

@section('content')
<section class="dashboard-page">
    <header class="welcome-block">
        <h2>Selamat datang, Admin YTKC</h2>
        <p>Kelola, simpan, dan temukan dokumen perusahaan dengan mudah dan aman.</p>
    </header>

    <div class="dashboard-grid">
        <div class="main-column">
            <div class="stats-grid">
                <article class="stat-card blue">
                    <svg class="stat-icon" viewBox="0 0 48 48" fill="none" stroke="#2d8cff" aria-hidden="true">
                        <path d="M14 5h16l8 8v30H14V5Z" stroke-width="3" stroke-linejoin="round"/>
                        <path d="M30 5v10h8M19 24h14M19 31h14M19 38h10" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    <div class="stat-copy">
                        <small>Total Dokumen</small>
                        <strong>12.458</strong>
                        <span>Semua Dokumen</span>
                    </div>
                </article>

                <article class="stat-card amber">
                    <svg class="stat-icon" viewBox="0 0 48 48" fill="none" stroke="#f7a40a" aria-hidden="true">
                        <circle cx="24" cy="24" r="17" stroke-width="3.5"/>
                        <path d="M24 13v12l7 5" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="stat-copy">
                        <small>Pending</small>
                        <strong>1.245</strong>
                        <span>Belum Disetujui</span>
                    </div>
                </article>

                <article class="stat-card green">
                    <svg class="stat-icon" viewBox="0 0 48 48" fill="none" stroke="#19ae5f" aria-hidden="true">
                        <circle cx="24" cy="24" r="17" stroke-width="3.5"/>
                        <path d="m15 24 6 6 13-14" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="stat-copy">
                        <small>Approved</small>
                        <strong>11.213</strong>
                        <span>Disetujui</span>
                    </div>
                </article>

                <article class="stat-card purple">
                    <svg class="stat-icon" viewBox="0 0 48 48" fill="none" stroke="#9271db" aria-hidden="true">
                        <path d="M10 41h28M14 41V14h14v27M28 41V22h8v19" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19 20h1M23 20h1M19 26h1M23 26h1M19 32h1M23 32h1M32 28h1M32 34h1" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <div class="stat-copy">
                        <small>Perusahaan</small>
                        <strong>12</strong>
                        <span>Dalam Yatika Corp</span>
                    </div>
                </article>
            </div>

            <div class="content-two">
                <article class="panel">
                    <h3 class="panel-title">Upload Dokumen</h3>
                    <div class="upload-box">
                        <div class="upload-inner">
                            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M17 42a12 12 0 0 1 .6-23.98A15 15 0 0 1 47 22a10 10 0 0 1 0 20h-8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M32 48V28m0 0-8 8m8-8 8 8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <strong>Tarik &amp; lepas file di sini</strong>
                            <span>atau</span>
                            <button type="button" class="primary-button">Pilih File</button>
                            <span class="upload-note">Format file: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP<br>Maks. ukuran file 100 MB</span>
                        </div>
                    </div>
                </article>

                <article class="panel">
                    <h3 class="panel-title">Format Penomoran Dokumen</h3>
                    <div class="number-card">
                        <p class="number-title">Dokumen Umum (3 kode)</p>
                        <p class="number-meta">FORMAT: Disiplin - Tipe Dokumen - Asal/Perusahaan<br><strong>CONTOH:</strong> <span class="example-code">GE-DE-YTKC-001</span></p>
                        <div class="code-flow">
                            <div class="code-token"><strong>GE</strong><span>Disiplin</span></div>
                            <div class="code-token"><strong>DE</strong><span>Tipe Dokumen</span></div>
                            <div class="code-token"><strong>YTKC</strong><span>Asal/Perusahaan</span></div>
                            <div class="code-token"><strong style="color:#11192f">001</strong><span>Nomor Urut</span></div>
                        </div>
                    </div>

                    <div class="number-card">
                        <p class="number-title">Dokumen Teknis (5 kode)</p>
                        <p class="number-meta">FORMAT: Proyek - Disiplin - Tipe - Sistem - Asal - Nomor Urut<br><strong>CONTOH:</strong> <span class="example-code">RKEF-PE-DR-NSTT-4400-345</span></p>
                        <div class="code-flow">
                            <div class="code-token hot"><strong>RKEF</strong><span>Proyek</span></div>
                            <div class="code-token"><strong>PE</strong><span>Disiplin</span></div>
                            <div class="code-token teal"><strong>DR</strong><span>Tipe</span></div>
                            <div class="code-token teal"><strong>NSTT</strong><span>Sistem</span></div>
                            <div class="code-token orange"><strong>4400</strong><span>Asal</span></div>
                            <div class="code-token"><strong style="color:#11192f">345</strong><span>Nomor Urut</span></div>
                        </div>
                    </div>
                </article>
            </div>

            <article class="panel document-table-panel">
                <h3 class="panel-title">Dokumen Terbaru</h3>
                <div style="overflow-x:auto;">
                    <table class="document-table">
                        <thead>
                            <tr>
                                <th style="width:34px;"></th>
                                <th>No. Dokumen</th>
                                <th>Judul Dokumen</th>
                                <th>Asal/Perusahaan</th>
                                <th>Tipe</th>
                                <th>Tanggal Upload</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                ['pdf', 'GE-DE-YTKC-012', 'Kebijakan Manajemen Dokumen', 'YTKC', 'DE - Description', '10 Mei 2025', 'approved', 'Approved'],
                                ['doc', 'GM-PR-YTKC-001', 'Prosedur Pengelolaan Dokumen', 'YTKC', 'PR - Procedure', '9 Mei 2025', 'approved', 'Approved'],
                                ['xls', 'GE-LS-NSTT-045', 'Daftar Dokumen Kontrak', 'NSTT', 'LS - List', '8 Mei 2025', 'pending', 'Pending'],
                                ['pdf', 'RKEF-PE-DR-NSTT-4400-345', 'Gambar Teknis Electric Furnace', 'NSTT', 'DR - Drawing', '7 Mei 2025', 'approved', 'Approved'],
                                ['doc', 'HS-PR-PRSS-010', 'Prosedur K3 Lingkungan Kerja', 'PRSS', 'PR - Procedure', '6 Mei 2025', 'pending', 'Pending'],
                            ] as $doc)
                                <tr>
                                    <td><span class="doc-icon {{ $doc[0] }}">{{ strtoupper($doc[0]) }}</span></td>
                                    <td>{{ $doc[1] }}</td>
                                    <td>{{ $doc[2] }}</td>
                                    <td>{{ $doc[3] }}</td>
                                    <td>{{ $doc[4] }}</td>
                                    <td>{{ $doc[5] }}</td>
                                    <td><span class="status-pill {{ $doc[6] }}">{{ $doc[7] }}</span></td>
                                    <td>
                                        <button type="button" class="eye-button" aria-label="Lihat dokumen">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.75 12s3.35-5.5 9.25-5.5 9.25 5.5 9.25 5.5-3.35 5.5-9.25 5.5S2.75 12 2.75 12Z"/><circle cx="12" cy="12" r="2.4" stroke-width="1.8"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="#" class="inline-link">Lihat semua dokumen <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2.2" d="m9 5 7 7-7 7"/></svg></a>
            </article>
        </div>

        <aside class="side-column">
            <article class="panel status-panel">
                <h3 class="panel-title">Status Dokumen</h3>
                <div class="donut-row">
                    <div class="donut" aria-hidden="true"></div>
                    <div class="legend">
                        <div class="legend-row"><span class="legend-dot green"></span><span>Approved</span><strong>11.213 (90,0%)</strong></div>
                        <div class="legend-row"><span class="legend-dot orange"></span><span>Pending</span><strong>1.245 (10,0%)</strong></div>
                    </div>
                </div>
            </article>

            <article class="panel search-panel">
                <h3 class="panel-title">Pencarian Cepat</h3>
                <select class="search-control" aria-label="Pilih field pencarian">
                    <option>Semua Field</option>
                    <option>No. Dokumen</option>
                    <option>Judul Dokumen</option>
                    <option>Tipe Dokumen</option>
                </select>
                <div class="search-box">
                    <input type="text" placeholder="Masukkan kata kunci..." aria-label="Kata kunci">
                    <button class="search-submit" type="button" aria-label="Cari">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.5" stroke-width="1.9"/><path stroke-linecap="round" stroke-width="2.2" d="m15.8 15.8 5 5"/></svg>
                    </button>
                </div>
                <a href="#" class="inline-link">Pencarian Lanjutan <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2.2" d="m9 5 7 7-7 7"/></svg></a>
            </article>

            <article class="panel task-panel">
                <h3 class="panel-title">Dokumen Perlu Tindakan</h3>
                <div class="task-summary">
                    <div class="summary-tile">
                        <svg fill="none" stroke="#f6a018" viewBox="0 0 24 24"><path stroke-linejoin="round" stroke-width="2" d="M7 3.5h7l4 4v13H7v-17Z"/><path stroke-linecap="round" stroke-width="2" d="M10 12h5M10 16h5"/></svg>
                        <div><span>Pending Review</span><strong>78</strong></div>
                    </div>
                    <div class="summary-tile">
                        <svg fill="none" stroke="#1272ef" viewBox="0 0 24 24"><path stroke-linejoin="round" stroke-width="2" d="M7 3.5h7l4 4v13H7v-17Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13h6M12 10l-2 3 2 3"/></svg>
                        <div><span>Revisi</span><strong>16</strong></div>
                    </div>
                    <div class="summary-tile">
                        <svg fill="none" stroke="#ff3b3b" viewBox="0 0 24 24"><path stroke-linejoin="round" stroke-width="2" d="M7 3.5h7l4 4v13H7v-17Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 14 2 2 4-5"/></svg>
                        <div><span>Butuh Approval Hari Ini</span><strong>8</strong></div>
                    </div>
                </div>

                <div class="task-list">
                    @foreach ([
                        ['pdf', 'RKEF-PE-DR-NSTT-4400-345', 'Gambar Teknis Electric Furnace', 'NSTT', 'pending', 'Pending'],
                        ['doc', 'GE-DE-YTKC-012', 'Kebijakan Manajemen Dokumen', 'YTKC', 'pending', 'Pending'],
                        ['doc', 'GM-PR-YTKC-001', 'Prosedur Pengelolaan Dokumen', 'YTKC', 'revision', 'Revisi'],
                        ['xls', 'HS-PR-PRSS-010', 'Prosedur K3 Lingkungan Kerja', 'PRSS', 'urgent', 'Urgent'],
                    ] as $task)
                        <div class="task-item">
                            <span class="doc-icon {{ $task[0] }}">{{ strtoupper($task[0]) }}</span>
                            <div>
                                <p class="task-title">{{ $task[1] }}</p>
                                <p class="task-desc">{{ $task[2] }}</p>
                            </div>
                            <span class="task-origin">{{ $task[3] }}</span>
                            <span class="task-badge {{ $task[4] }}">{{ $task[5] }}</span>
                            <button type="button" class="review-button">Review</button>
                        </div>
                    @endforeach
                </div>

                <a href="#" class="inline-link">Lihat semua tugas <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2.2" d="m9 5 7 7-7 7"/></svg></a>
            </article>
        </aside>
    </div>
</section>
@endsection
