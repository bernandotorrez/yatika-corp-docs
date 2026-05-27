@extends('layouts.app')

@section('title', 'Upload Dokumen')
@section('breadcrumb')
    <span>Dashboard</span>
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
    <span>Upload Dokumen</span>
@endsection

@push('styles')
<style>
    .upload-page {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 536px;
        gap: 26px;
        align-items: start;
    }

    .upload-left,
    .upload-right {
        display: grid;
        gap: 12px;
    }

    .upload-panel {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(16, 35, 64, 0.03);
    }

    .form-panel {
        padding: 18px 16px 14px;
    }

    .side-panel {
        padding: 17px 15px 15px;
    }

    .section-title {
        margin: 0 0 22px;
        color: #0062dc;
        font-size: 16px;
        line-height: 1.2;
        font-weight: 800;
    }

    .side-title {
        margin: 0 0 15px;
        color: #11192f;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 800;
    }

    .doc-type-row {
        display: flex;
        align-items: center;
        gap: 22px;
        margin-bottom: 19px;
    }

    .field-label,
    .radio-label {
        color: #11192f;
        font-size: 12px;
        line-height: 1.2;
        font-weight: 700;
    }

    .field-label {
        display: block;
        margin-bottom: 7px;
    }

    .required {
        color: #ef3f3f;
    }

    .radio-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-weight: 600;
    }

    .radio-label input {
        width: 15px;
        height: 15px;
        margin: 0;
        accent-color: #0067e7;
    }

    .form-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        position: relative;
    }

    .form-columns::before {
        content: '';
        position: absolute;
        top: 17px;
        bottom: 8px;
        left: 50%;
        width: 1px;
        background: #e5ebf3;
    }

    .field-grid {
        display: grid;
        gap: 10px;
    }

    .form-field input,
    .form-field select,
    .form-field textarea,
    .extra-select,
    .extra-input {
        width: 100%;
        border: 1px solid #d8e0eb;
        border-radius: 5px;
        color: #16233c;
        background: #ffffff;
        outline: none;
        font-size: 11px;
        font-weight: 600;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .form-field input,
    .form-field select,
    .extra-select {
        height: 27px;
        padding: 0 10px;
    }

    .form-field textarea,
    .extra-input {
        min-height: 53px;
        padding: 9px 10px;
        resize: vertical;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus,
    .extra-select:focus,
    .extra-input:focus {
        border-color: #0a68e1;
        box-shadow: 0 0 0 3px rgba(10, 104, 225, .1);
    }

    .form-field input::placeholder,
    .form-field textarea::placeholder,
    .extra-input::placeholder {
        color: #98a5b9;
    }

    .disabled-select {
        color: #98a5b9 !important;
        background: #f6f8fb !important;
    }

    .date-shell {
        position: relative;
        width: 190px;
    }

    .date-shell svg {
        position: absolute;
        right: 10px;
        top: 50%;
        width: 14px;
        height: 14px;
        transform: translateY(-50%);
        color: #14213a;
        pointer-events: none;
    }

    .info-banner {
        min-height: 31px;
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 11px;
        padding: 0 12px;
        border: 1px solid #93c5fd;
        border-radius: 5px;
        color: #0059cb;
        background: #eaf4ff;
        font-size: 11px;
        font-weight: 700;
    }

    .info-banner svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    .file-section {
        display: grid;
        grid-template-columns: 1fr 1.22fr;
        gap: 22px;
        align-items: stretch;
    }

    .drop-box {
        min-height: 127px;
        display: grid;
        place-items: center;
        border: 1.5px dashed #bfc9d8;
        border-radius: 7px;
        text-align: center;
    }

    .drop-box svg {
        width: 46px;
        height: 46px;
        color: #61a4fb;
    }

    .drop-box strong {
        display: block;
        margin-top: 4px;
        color: #16233c;
        font-size: 12px;
        font-weight: 800;
    }

    .choose-button {
        min-width: 97px;
        height: 28px;
        margin-top: 8px;
        border: 0;
        border-radius: 5px;
        color: #ffffff;
        background: linear-gradient(180deg, #0764dc 0%, #0055c8 100%);
        font-size: 11px;
        font-weight: 800;
    }

    .file-note {
        margin: 12px 0 0;
        color: #5c687c;
        font-size: 10px;
        line-height: 1.5;
    }

    .chosen-title {
        margin: 0 0 10px;
        color: #11192f;
        font-size: 12px;
        font-weight: 800;
    }

    .selected-file {
        min-height: 107px;
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 10px;
        border: 1px solid #dbe3ee;
        border-radius: 7px;
        background: #ffffff;
        position: relative;
    }

    .file-icon {
        width: 21px;
        height: 26px;
        display: grid;
        place-items: center;
        border-radius: 3px;
        color: #ffffff;
        background: #ef3939;
        font-size: 7px;
        line-height: 1;
        font-weight: 800;
    }

    .selected-file strong {
        display: block;
        color: #16233c;
        font-size: 11px;
        line-height: 1.25;
        font-weight: 700;
    }

    .selected-file span {
        display: block;
        margin-top: 4px;
        color: #647084;
        font-size: 10px;
    }

    .remove-file {
        position: absolute;
        right: 7px;
        top: 7px;
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border: 1px solid #d8e0eb;
        border-radius: 5px;
        color: #28344b;
        background: #ffffff;
    }

    .remove-file svg {
        width: 13px;
        height: 13px;
    }

    .extra-grid {
        display: grid;
        grid-template-columns: 1fr 122px 1fr;
        gap: 18px;
    }

    .actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 12px;
        padding-top: 16px;
        border-top: 1px solid #e8edf4;
    }

    .action-right {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .secondary-button,
    .save-button {
        height: 31px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 800;
    }

    .secondary-button {
        min-width: 86px;
        border: 1px solid #cdd6e3;
        color: #1a263d;
        background: #ffffff;
    }

    .save-button {
        min-width: 134px;
        border: 0;
        color: #ffffff;
        background: linear-gradient(180deg, #0865dc 0%, #0055c8 100%);
    }

    .preview-card {
        border: 1px solid #dfe7f1;
        border-radius: 7px;
        padding: 17px 14px 14px;
        background: #ffffff;
    }

    .preview-label {
        margin: 0;
        color: #005edb;
        font-size: 12px;
        font-weight: 800;
    }

    .preview-label span {
        display: block;
        margin-top: 8px;
    }

    .preview-flow {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 31px;
        margin-top: 15px;
        position: relative;
    }

    .preview-token {
        min-height: 64px;
        display: grid;
        place-items: center;
        border: 1px solid #e1e8f1;
        border-radius: 6px;
        text-align: center;
        position: relative;
    }

    .preview-token:not(:last-child)::after {
        content: '-';
        position: absolute;
        right: -19px;
        top: 50%;
        transform: translateY(-50%);
        color: #14213a;
        font-size: 18px;
        font-weight: 800;
    }

    .preview-token strong {
        display: block;
        color: #005edb;
        font-size: 15px;
        font-weight: 800;
    }

    .preview-token span {
        display: block;
        margin-top: 8px;
        color: #526078;
        font-size: 9px;
        font-weight: 600;
    }

    .down-arrow {
        display: grid;
        place-items: center;
        height: 42px;
        color: #b8d6ff;
    }

    .down-arrow svg {
        width: 24px;
        height: 24px;
    }

    .auto-number {
        min-height: 86px;
        display: grid;
        place-items: center;
        border: 1px solid #bae2df;
        border-radius: 6px;
        background: #effffc;
        text-align: center;
    }

    .auto-number span {
        color: #18233a;
        font-size: 12px;
        font-weight: 600;
    }

    .auto-number span em {
        color: #168966;
        font-style: normal;
    }

    .auto-number strong {
        display: block;
        margin-top: 12px;
        color: #101a33;
        font-size: 24px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: 0;
    }

    .preview-note,
    .success-note {
        min-height: 36px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        padding: 0 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
    }

    .preview-note {
        border: 1px solid #a8cdfb;
        color: #16233c;
        background: #eaf4ff;
    }

    .success-note {
        border: 1px solid #b9e6cc;
        color: #17834e;
        background: #eaf9f1;
    }

    .preview-note svg,
    .success-note svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    .rules-tabs {
        display: inline-flex;
        align-items: flex-end;
        border-bottom: 1px solid #dfe7f1;
    }

    .rules-tab {
        height: 31px;
        display: inline-flex;
        align-items: center;
        padding: 0 14px;
        border: 1px solid #dfe7f1;
        border-bottom: 0;
        border-radius: 6px 6px 0 0;
        color: #3b465a;
        background: #f8fafc;
        font-size: 11px;
        font-weight: 800;
    }

    .rules-tab.active {
        color: #005edb;
        background: #ffffff;
    }

    .rules-box {
        margin-top: -1px;
        border: 1px solid #dfe7f1;
        border-radius: 0 6px 6px 6px;
        padding: 12px 15px;
        color: #1d2a42;
        background: #ffffff;
        font-size: 11px;
        line-height: 1.65;
        font-weight: 600;
    }

    .rules-box p {
        margin: 0 0 7px;
    }

    .rules-box ul {
        margin: 0;
        padding-left: 16px;
    }

    .rules-box strong {
        display: inline-block;
        min-width: 116px;
    }

    .side-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        color: #005edb;
        font-size: 11px;
        font-weight: 800;
    }

    .side-link svg {
        width: 13px;
        height: 13px;
    }

    .process-flow {
        display: grid;
        grid-template-columns: 1fr 20px 1fr 20px 1fr 20px 1fr;
        align-items: center;
        margin-top: 7px;
    }

    .process-step {
        min-height: 97px;
        display: grid;
        place-items: center;
        border: 1px solid #dfe7f1;
        border-radius: 7px;
        text-align: center;
        position: relative;
        padding: 10px 7px;
    }

    .step-number {
        position: absolute;
        top: -13px;
        left: 50%;
        width: 21px;
        height: 21px;
        display: grid;
        place-items: center;
        transform: translateX(-50%);
        border-radius: 50%;
        color: #ffffff;
        background: #2aa265;
        font-size: 10px;
        font-weight: 800;
    }

    .process-step svg {
        width: 30px;
        height: 30px;
        color: #5d7da7;
    }

    .process-step strong {
        display: block;
        margin-top: 7px;
        color: #14213a;
        font-size: 10px;
        font-weight: 800;
    }

    .process-step span {
        display: block;
        margin-top: 4px;
        color: #536176;
        font-size: 8px;
        line-height: 1.35;
        font-weight: 600;
    }

    .process-arrow {
        color: #8aa0bb;
        text-align: center;
        font-size: 22px;
        font-weight: 500;
    }

    @media (max-width: 1500px) {
        .upload-page {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 900px) {
        .form-columns,
        .file-section,
        .extra-grid {
            grid-template-columns: 1fr;
        }

        .form-columns::before {
            display: none;
        }

        .process-flow {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .process-arrow {
            transform: rotate(90deg);
        }
    }
</style>
@endpush

@section('content')
<form id="upload-form" class="upload-page" enctype="multipart/form-data">
    @csrf
    <div class="upload-left">
        <section class="upload-panel form-panel">
            <h2 class="section-title">1. Informasi Dokumen</h2>

            <div class="doc-type-row">
                <span class="field-label" style="margin-bottom:0;">Jenis Dokumen</span>
                <label class="radio-label">
                    <input type="radio" name="document_category" value="general" checked>
                    Dokumen Umum
                </label>
                <label class="radio-label">
                    <input type="radio" name="document_category" value="technical">
                    Dokumen Teknis (Proyek)
                </label>
            </div>

            <div class="form-columns">
                <div class="field-grid">
                    <div class="form-field">
                        <label class="field-label" for="discipline-select">Disiplin <span class="required">*</span></label>
                        <select name="discipline_code" id="discipline-select" required>
                            <option value="GE">GE - General</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="doctype-select">Tipe Dokumen <span class="required">*</span></label>
                        <select name="document_type_code" id="doctype-select" required>
                            <option value="DE">DE - Description</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="origin-code">Asal / Perusahaan <span class="required">*</span></label>
                        <select name="origin_code" id="origin-code" required>
                            <option value="YTKC">YTKC - Yatika Corp</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="doc-title">Judul Dokumen <span class="required">*</span></label>
                        <input type="text" id="doc-title" name="title" value="Kebijakan Manajemen Dokumen" required>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="doc-description">Deskripsi</label>
                        <textarea id="doc-description" name="description">Dokumen kebijakan mengenai pengelolaan dokumen di lingkungan grup Yatika Corp.</textarea>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="doc-date">Tanggal Dokumen <span class="required">*</span></label>
                        <div class="date-shell">
                            <input type="text" id="doc-date" name="document_date" value="10/05/2025">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="4" y="5.5" width="16" height="14" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M8 3.5v4M16 3.5v4M4 10h16"/></svg>
                        </div>
                    </div>
                </div>

                <div class="field-grid" id="technical-fields">
                    <div class="form-field">
                        <label class="field-label" for="project-code">Proyek</label>
                        <select id="project-code" name="project_code" class="disabled-select">
                            <option value="">Pilih Proyek</option>
                            <option value="RKEF">RKEF</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="technical-discipline">Disiplin</label>
                        <select id="technical-discipline" class="disabled-select">
                            <option>Pilih Disiplin</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="technical-type">Tipe Dokumen</label>
                        <select id="technical-type" class="disabled-select">
                            <option>Pilih Tipe</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="system-area">Sistem / Area</label>
                        <select id="system-area" name="system_area_code" class="disabled-select">
                            <option value="">Pilih Sistem / Area</option>
                            <option value="4400">4400</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="technical-origin">Asal / Perusahaan</label>
                        <select id="technical-origin" class="disabled-select">
                            <option>Pilih Asal</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="info-banner">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.7"/><path stroke-linecap="round" stroke-width="1.7" d="M12 11v5M12 8h.01"/></svg>
                Nomor dokumen akan dibuat otomatis oleh sistem setelah data disimpan.
            </div>
        </section>

        <section class="upload-panel form-panel">
            <h2 class="section-title">2. File Dokumen</h2>
            <div class="file-section">
                <div class="drop-box">
                    <div>
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M17 42a12 12 0 0 1 .6-23.98A15 15 0 0 1 47 22a10 10 0 0 1 0 20h-8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M32 48V28m0 0-8 8m8-8 8 8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <strong>Tarik &amp; lepas file di sini</strong>
                        <button type="button" class="choose-button" id="choose-file-btn">Pilih File</button>
                        <input type="file" name="file" id="file-input" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip" hidden>
                        <p class="file-note">Format file: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP<br>Maks. ukuran file 100 MB</p>
                    </div>
                </div>

                <div>
                    <p class="chosen-title">File yang dipilih</p>
                    <div class="selected-file" id="selected-file-box">
                        <span class="file-icon">PDF</span>
                        <div>
                            <strong id="selected-file-name">Kebijakan_Manajemen_Dokumen_YTKC_v1.0.pdf</strong>
                            <span id="selected-file-size">2.45 MB</span>
                        </div>
                        <button class="remove-file" type="button" id="remove-file" aria-label="Hapus file">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6 6 18"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="upload-panel form-panel">
            <h2 class="section-title">3. Informasi Tambahan</h2>
            <div class="extra-grid">
                <div>
                    <label class="field-label" for="tag-category">Tag / Kategori</label>
                    <select class="extra-select" id="tag-category" name="tags">
                        <option>Pilih atau ketik tag...</option>
                    </select>
                </div>
                <div>
                    <label class="field-label" for="initial-status">Status Awal</label>
                    <select class="extra-select" id="initial-status" name="status">
                        <option>Pending</option>
                    </select>
                </div>
                <div>
                    <label class="field-label" for="note">Catatan (Opsional)</label>
                    <textarea class="extra-input" id="note" name="note" placeholder="Tulis catatan jika diperlukan..."></textarea>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('dashboard') }}" class="secondary-button" style="display:inline-grid;place-items:center;">Kembali</a>
                <div class="action-right">
                    <button type="reset" class="secondary-button">Reset</button>
                    <button type="submit" id="submit-btn" class="save-button">Simpan Dokumen</button>
                </div>
            </div>
        </section>
    </div>

    <aside class="upload-right">
        <section class="upload-panel side-panel">
            <h3 class="side-title">Preview Nomor Dokumen</h3>
            <div class="preview-card">
                <p class="preview-label">Format <span>Dokumen Umum (3 kode)</span></p>
                <div class="preview-flow">
                    <div class="preview-token"><strong>GE</strong><span>Disiplin</span></div>
                    <div class="preview-token"><strong style="color:#11192f">DE</strong><span>Tipe Dokumen</span></div>
                    <div class="preview-token"><strong style="color:#11192f">YTKC</strong><span>Asal/Perusahaan</span></div>
                    <div class="preview-token"><strong style="color:#11192f">001</strong><span>Nomor Urut</span></div>
                </div>
                <div class="down-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="3" d="M12 4v15m0 0-6-6m6 6 6-6"/></svg>
                </div>
                <div class="auto-number">
                    <div>
                        <span>Nomor Dokumen <em>(Otomatis)</em></span>
                        <strong>GE-DE-YTKC-001</strong>
                    </div>
                </div>
                <div class="preview-note">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.7"/><path stroke-linecap="round" stroke-width="1.7" d="M12 11v5M12 8h.01"/></svg>
                    Nomor urut (001) adalah nomor selanjutnya untuk disiplin GE.
                </div>
            </div>
        </section>

        <section class="upload-panel side-panel">
            <h3 class="side-title">Aturan Penomoran</h3>
            <div class="rules-tabs">
                <span class="rules-tab active">Dokumen Umum</span>
                <span class="rules-tab">Dokumen Teknis (Proyek)</span>
            </div>
            <div class="rules-box">
                <p><strong>Format:</strong> Disiplin -- Tipe Dokumen -- Asal/Perusahaan -- Nomor Urut</p>
                <ul>
                    <li><strong>Disiplin</strong>: Kode klasifikasi bidang (contoh: GE, GM, PE)</li>
                    <li><strong>Tipe Dokumen</strong>: Kode jenis dokumen (contoh: DE, DR, PR)</li>
                    <li><strong>Asal/Perusahaan</strong>: Kode perusahaan asal dokumen (contoh: YTKC)</li>
                    <li><strong>Nomor Urut</strong>: Nomor urut berdasarkan disiplin (3 digit)</li>
                </ul>
            </div>
            <a href="#" class="side-link">Lihat Panduan Penomoran <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5h5v5M10 14 19 5M19 14v5H5V5h5"/></svg></a>
        </section>

        <section class="upload-panel side-panel">
            <h3 class="side-title">Alur Proses Upload</h3>
            <div class="process-flow">
                <div class="process-step">
                    <span class="step-number">1</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 64 64"><path d="M17 42a12 12 0 0 1 .6-23.98A15 15 0 0 1 47 22a10 10 0 0 1 0 20h-8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 48V28m0 0-8 8m8-8 8 8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <strong>Upload File</strong><span>Pilih &amp; unggah file dokumen</span>
                </div>
                <div class="process-arrow">→</div>
                <div class="process-step">
                    <span class="step-number">2</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M8 6h12M8 12h12M8 18h12"/><circle cx="4" cy="6" r="1.4" fill="currentColor"/><circle cx="4" cy="12" r="1.4" fill="currentColor"/><circle cx="4" cy="18" r="1.4" fill="currentColor"/></svg>
                    <strong>Isi Data</strong><span>Lengkapi informasi dokumen</span>
                </div>
                <div class="process-arrow">→</div>
                <div class="process-step">
                    <span class="step-number">3</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="7" ry="3" stroke-width="1.8"/><path stroke-width="1.8" d="M5 5v14c0 1.66 3.13 3 7 3s7-1.34 7-3V5"/><path stroke-width="1.8" d="M5 12c0 1.66 3.13 3 7 3s7-1.34 7-3"/></svg>
                    <strong>Simpan</strong><span>File ke NAS &amp; data ke database</span>
                </div>
                <div class="process-arrow">→</div>
                <div class="process-step">
                    <span class="step-number">4</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.9"/><path stroke-linecap="round" stroke-width="2.2" d="m15.5 15.5 5 5"/></svg>
                    <strong>Selesai</strong><span>Dokumen siap dicari &amp; dikelola</span>
                </div>
            </div>
            <div class="success-note">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.7"/><path stroke-linecap="round" stroke-width="1.7" d="M12 11v5M12 8h.01"/></svg>
                Satu kali proses upload, data &amp; file tersimpan otomatis tanpa duplikasi kerja.
            </div>
        </section>
    </aside>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const fallbackCompanies = [
        { origin_code: 'YTKC', legal_name: 'Yatika Corp', status: 'active' },
        { origin_code: 'NSTT', legal_name: 'Nusantara Smelter', status: 'active' },
        { origin_code: 'PRSS', legal_name: 'Prima Resources', status: 'active' },
    ];
    const fallbackDisciplines = [
        { code: 'GE', description: 'General' },
        { code: 'PE', description: 'Process Engineering' },
        { code: 'GM', description: 'General Management' },
    ];
    const fallbackTypes = [
        { code: 'DE', description: 'Description' },
        { code: 'DR', description: 'Drawing' },
        { code: 'PR', description: 'Procedure' },
    ];

    function fillOptions($select, items, formatter, selectedValue) {
        const existing = $select.val();
        $select.empty();
        items.forEach(item => $select.append(formatter(item)));
        $select.val(selectedValue || existing || $select.find('option:first').val());
    }

    function setTechnicalEnabled(enabled) {
        $('#technical-fields select').prop('disabled', !enabled).toggleClass('disabled-select', !enabled);
    }

    setTechnicalEnabled(false);

    $('input[name="document_category"]').on('change', function() {
        setTechnicalEnabled($(this).val() === 'technical');
    });

    $('#choose-file-btn').on('click', function() {
        $('#file-input').trigger('click');
    });

    $('#file-input').on('change', function() {
        const file = this.files && this.files[0];
        if (!file) return;
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        const ext = (file.name.split('.').pop() || 'FILE').toUpperCase().slice(0, 4);
        $('#selected-file-name').text(file.name);
        $('#selected-file-size').text(`${sizeMb} MB`);
        $('.file-icon').first().text(ext === 'PDF' ? 'PDF' : ext);
    });

    $('#remove-file').on('click', function() {
        $('#file-input').val('');
        $('#selected-file-name').text('Belum ada file dipilih');
        $('#selected-file-size').text('-');
    });

    $.get('/admin/companies')
        .done(function(data) {
            fillOptions($('#origin-code'), data.filter(c => c.status === 'active'), c => `<option value="${c.origin_code}">${c.origin_code} - ${c.legal_name}</option>`, 'YTKC');
        })
        .fail(function() {
            fillOptions($('#origin-code'), fallbackCompanies, c => `<option value="${c.origin_code}">${c.origin_code} - ${c.legal_name}</option>`, 'YTKC');
        });

    $.get('/admin/master/discipline-codes')
        .done(function(data) {
            fillOptions($('#discipline-select'), data, item => `<option value="${item.code}">${item.code} - ${item.description}</option>`, 'GE');
        })
        .fail(function() {
            fillOptions($('#discipline-select'), fallbackDisciplines, item => `<option value="${item.code}">${item.code} - ${item.description}</option>`, 'GE');
        });

    $.get('/admin/master/document-type-codes')
        .done(function(data) {
            fillOptions($('#doctype-select'), data, item => `<option value="${item.code}">${item.code} - ${item.description}</option>`, 'DE');
        })
        .fail(function() {
            fillOptions($('#doctype-select'), fallbackTypes, item => `<option value="${item.code}">${item.code} - ${item.description}</option>`, 'DE');
        });

    $('#upload-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const loadTimer = setTimeout(() => $('#submit-btn').prop('disabled', true).text('Menyimpan...'), 200);

        $.ajax({
            url: '{{ route("documents.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function() {
                clearTimeout(loadTimer);
                $('#submit-btn').prop('disabled', false).text('Simpan Dokumen');
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Dokumen berhasil disimpan.', showConfirmButton: false, timer: 3000 });
            },
            error: function(xhr) {
                clearTimeout(loadTimer);
                $('#submit-btn').prop('disabled', false).text('Simpan Dokumen');
                let msg = 'Gagal menyimpan dokumen.';
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
            }
        });
    });
});
</script>
@endpush
