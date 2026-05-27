@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Selamat datang, Admin YTKC</h2>
    <p class="text-sm text-gray-500 mt-1">Kelola, simpan, dan temukan dokumen perusahaan dengan mudah dan aman.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <p class="text-[11px] text-gray-500 uppercase tracking-wide font-medium">Total Dokumen</p>
            <p class="text-2xl font-bold text-gray-900">12.458</p>
            <p class="text-[11px] text-gray-400">Semua Dokumen</p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-[11px] text-gray-500 uppercase tracking-wide font-medium">Pending</p>
            <p class="text-2xl font-bold text-gray-900">1.245</p>
            <p class="text-[11px] text-gray-400">Belum Disetujui</p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-[11px] text-gray-500 uppercase tracking-wide font-medium">Approved</p>
            <p class="text-2xl font-bold text-gray-900">11.213</p>
            <p class="text-[11px] text-gray-400">Disetujui</p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <div>
            <p class="text-[11px] text-gray-500 uppercase tracking-wide font-medium">Perusahaan</p>
            <p class="text-2xl font-bold text-gray-900">12</p>
            <p class="text-[11px] text-gray-400">Dalam Yatika Corp</p>
        </div>
    </div>
</div>

<!-- Middle Section: Upload, Format, Status, Search -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <!-- Left Column: Upload + Format -->
    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Upload Dokumen -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Upload Dokumen</h3>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                </div>
                <p class="text-sm text-gray-600 font-medium">Tarik & lepas file di sini</p>
                <p class="text-xs text-gray-400 mt-1">atau</p>
                <button class="mt-3 px-5 py-2 bg-[#0f1b35] text-white text-sm rounded-lg hover:bg-[#1a2d4f] transition">Pilih File</button>
                <p class="text-[10px] text-gray-400 mt-3">Format file: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP</p>
                <p class="text-[10px] text-gray-400">Maks. ukuran file 100 MB</p>
            </div>
        </div>

        <!-- Format Penomoran Dokumen -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Format Penomoran Dokumen</h3>
            <!-- Dokumen Umum -->
            <div class="mb-4">
                <p class="text-xs font-semibold text-blue-700 mb-1">Dokumen Umum (3 kode)</p>
                <p class="text-[11px] text-gray-500">FORMAT: Disiplin - Tipe Dokumen - Asal/Perusahaan</p>
                <p class="text-[11px] text-gray-500 mb-2">CONTOH: GE-DE-YTKC-001</p>
                <div class="flex gap-2">
                    <div class="flex flex-col items-center">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded">GE</span>
                        <span class="text-[9px] text-gray-400 mt-1">Disiplin</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded">DE</span>
                        <span class="text-[9px] text-gray-400 mt-1">Tipe Dokumen</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded">YTKC</span>
                        <span class="text-[9px] text-gray-400 mt-1">Asal/Perusahaan</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-3 py-1 rounded">001</span>
                        <span class="text-[9px] text-gray-400 mt-1">Nomor Urut</span>
                    </div>
                </div>
            </div>
            <!-- Dokumen Teknis -->
            <div>
                <p class="text-xs font-semibold text-blue-700 mb-1">Dokumen Teknis (5 kode)</p>
                <p class="text-[11px] text-gray-500">FORMAT: Proyek - Disiplin - Tipe - Sistem - Asal - Nomor Urut</p>
                <p class="text-[11px] text-gray-500 mb-2">CONTOH: RKEF-PE-DR-NSTT-4400-345</p>
                <div class="flex gap-2 flex-wrap">
                    <div class="flex flex-col items-center">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">RKEF</span>
                        <span class="text-[9px] text-gray-400 mt-1">Proyek</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">PE</span>
                        <span class="text-[9px] text-gray-400 mt-1">Disiplin</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">DR</span>
                        <span class="text-[9px] text-gray-400 mt-1">Tipe</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">NSTT</span>
                        <span class="text-[9px] text-gray-400 mt-1">Sistem</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">4400</span>
                        <span class="text-[9px] text-gray-400 mt-1">Asal</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">345</span>
                        <span class="text-[9px] text-gray-400 mt-1">Nomor Urut</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Status + Pencarian -->
    <div class="space-y-4">
        <!-- Status Dokumen (Donut Chart) -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Status Dokumen</h3>
            <div class="flex items-center gap-4">
                <div class="relative w-24 h-24">
                    <svg class="w-24 h-24 transform -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" stroke="#e5e7eb" stroke-width="12" fill="none"/>
                        <circle cx="50" cy="50" r="40" stroke="#22c55e" stroke-width="12" fill="none" stroke-dasharray="226.2" stroke-dashoffset="22.6" stroke-linecap="round"/>
                        <circle cx="50" cy="50" r="40" stroke="#f59e0b" stroke-width="12" fill="none" stroke-dasharray="226.2" stroke-dashoffset="203.6" stroke-linecap="round" transform="rotate(324 50 50)"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        <span class="text-xs text-gray-600">Approved</span>
                        <span class="text-xs font-semibold text-gray-900 ml-auto">11.213 (90,0%)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                        <span class="text-xs text-gray-600">Pending</span>
                        <span class="text-xs font-semibold text-gray-900 ml-auto">1.245 (10,0%)</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pencarian Cepat -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Pencarian Cepat</h3>
            <div class="mb-3">
                <select class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Semua Field</option>
                    <option>No. Dokumen</option>
                    <option>Judul</option>
                    <option>Tipe</option>
                </select>
            </div>
            <div class="relative">
                <input type="text" placeholder="Masukkan kata kunci..." class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 pr-10 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>
            <a href="#" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Pencarian Lanjutan &rsaquo;</a>
        </div>
    </div>
</div>

<!-- Bottom Section: Dokumen Terbaru + Dokumen Perlu Tindakan -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <!-- Dokumen Terbaru -->
    <div class="lg:col-span-2 bg-white rounded-xl p-5 border border-gray-200">
        <h3 class="text-sm font-semibold text-gray-900 mb-4">Dokumen Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-500 border-b border-gray-200">
                        <th class="pb-2 font-medium"></th>
                        <th class="pb-2 font-medium">No. Dokumen</th>
                        <th class="pb-2 font-medium">Judul Dokumen</th>
                        <th class="pb-2 font-medium">Asal/Perusahaan</th>
                        <th class="pb-2 font-medium">Tipe</th>
                        <th class="pb-2 font-medium">Tanggal Upload</th>
                        <th class="pb-2 font-medium">Status</th>
                        <th class="pb-2 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5"><span class="w-6 h-6 bg-red-100 rounded flex items-center justify-center"><svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/></svg></span></td>
                        <td class="py-2.5 text-xs font-medium text-gray-900">GE-DE-YTKC-012</td>
                        <td class="py-2.5 text-xs text-gray-600">Kebijakan Manajemen Dokumen</td>
                        <td class="py-2.5 text-xs text-gray-600">YTKC</td>
                        <td class="py-2.5 text-xs text-gray-600">DE - Description</td>
                        <td class="py-2.5 text-xs text-gray-600">10 Mei 2025</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-green-100 text-green-700">Approved</span></td>
                        <td class="py-2.5"><button class="text-gray-400 hover:text-gray-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5"><span class="w-6 h-6 bg-red-100 rounded flex items-center justify-center"><svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/></svg></span></td>
                        <td class="py-2.5 text-xs font-medium text-gray-900">GM-PR-YTKC-001</td>
                        <td class="py-2.5 text-xs text-gray-600">Prosedur Pengelolaan Dokumen</td>
                        <td class="py-2.5 text-xs text-gray-600">YTKC</td>
                        <td class="py-2.5 text-xs text-gray-600">PR - Procedure</td>
                        <td class="py-2.5 text-xs text-gray-600">9 Mei 2025</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-green-100 text-green-700">Approved</span></td>
                        <td class="py-2.5"><button class="text-gray-400 hover:text-gray-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5"><span class="w-6 h-6 bg-red-100 rounded flex items-center justify-center"><svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/></svg></span></td>
                        <td class="py-2.5 text-xs font-medium text-gray-900">GE-LS-NSTT-045</td>
                        <td class="py-2.5 text-xs text-gray-600">Daftar Dokumen Kontrak</td>
                        <td class="py-2.5 text-xs text-gray-600">NSTT</td>
                        <td class="py-2.5 text-xs text-gray-600">LS - List</td>
                        <td class="py-2.5 text-xs text-gray-600">8 Mei 2025</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-yellow-100 text-yellow-700">Pending</span></td>
                        <td class="py-2.5"><button class="text-gray-400 hover:text-gray-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5"><span class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center"><svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/></svg></span></td>
                        <td class="py-2.5 text-xs font-medium text-gray-900">RKEF-PE-DR-NSTT-4400-345</td>
                        <td class="py-2.5 text-xs text-gray-600">Gambar Teknis Electric Furnace</td>
                        <td class="py-2.5 text-xs text-gray-600">NSTT</td>
                        <td class="py-2.5 text-xs text-gray-600">DR - Drawing</td>
                        <td class="py-2.5 text-xs text-gray-600">7 Mei 2025</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-green-100 text-green-700">Approved</span></td>
                        <td class="py-2.5"><button class="text-gray-400 hover:text-gray-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2.5"><span class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center"><svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/></svg></span></td>
                        <td class="py-2.5 text-xs font-medium text-gray-900">HS-PR-PRSS-010</td>
                        <td class="py-2.5 text-xs text-gray-600">Prosedur K3 Lingkungan Kerja</td>
                        <td class="py-2.5 text-xs text-gray-600">PRSS</td>
                        <td class="py-2.5 text-xs text-gray-600">PR - Procedure</td>
                        <td class="py-2.5 text-xs text-gray-600">6 Mei 2025</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-yellow-100 text-yellow-700">Pending</span></td>
                        <td class="py-2.5"><button class="text-gray-400 hover:text-gray-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <a href="#" class="text-xs text-blue-600 hover:underline mt-3 inline-block">Lihat semua dokumen &rsaquo;</a>
    </div>

    <!-- Dokumen Perlu Tindakan -->
    <div class="bg-white rounded-xl p-5 border border-gray-200">
        <h3 class="text-sm font-semibold text-gray-900 mb-4">Dokumen Perlu Tindakan</h3>
        <!-- Summary badges -->
        <div class="flex gap-3 mb-4">
            <div class="text-center">
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    <span class="text-[10px] text-gray-500">Pending Review</span>
                </div>
                <p class="text-xl font-bold text-gray-900">78</p>
            </div>
            <div class="text-center">
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    <span class="text-[10px] text-gray-500">Revisi</span>
                </div>
                <p class="text-xl font-bold text-gray-900">16</p>
            </div>
            <div class="text-center">
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    <span class="text-[10px] text-gray-500">Butuh Approval Hari Ini</span>
                </div>
                <p class="text-xl font-bold text-gray-900">8</p>
            </div>
        </div>

        <!-- Action Items -->
        <div class="space-y-3">
            <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-medium text-gray-900 truncate">RKEF-PE-DR-NSTT-4400-345</p>
                    <p class="text-[10px] text-gray-400 truncate">Gambar Teknis Electric Furnace</p>
                </div>
                <span class="text-[9px] font-medium bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">NSTT</span>
                <span class="text-[9px] font-medium bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">Pending</span>
                <button class="text-[10px] text-blue-600 border border-blue-200 px-2 py-0.5 rounded hover:bg-blue-50">Review</button>
            </div>
            <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-medium text-gray-900 truncate">GE-DE-YTKC-012</p>
                    <p class="text-[10px] text-gray-400 truncate">Kebijakan Manajemen Dokumen</p>
                </div>
                <span class="text-[9px] font-medium bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">YTKC</span>
                <span class="text-[9px] font-medium bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">Pending</span>
                <button class="text-[10px] text-blue-600 border border-blue-200 px-2 py-0.5 rounded hover:bg-blue-50">Review</button>
            </div>
            <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-medium text-gray-900 truncate">GM-PR-YTKC-001</p>
                    <p class="text-[10px] text-gray-400 truncate">Prosedur Pengelolaan Dokumen</p>
                </div>
                <span class="text-[9px] font-medium bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">YTKC</span>
                <span class="text-[9px] font-medium bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded">Revisi</span>
                <button class="text-[10px] text-blue-600 border border-blue-200 px-2 py-0.5 rounded hover:bg-blue-50">Review</button>
            </div>
            <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-medium text-gray-900 truncate">HS-PR-PRSS-010</p>
                    <p class="text-[10px] text-gray-400 truncate">Prosedur K3 Lingkungan Kerja</p>
                </div>
                <span class="text-[9px] font-medium bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">PRSS</span>
                <span class="text-[9px] font-medium bg-red-100 text-red-700 px-1.5 py-0.5 rounded">Urgent</span>
                <button class="text-[10px] text-blue-600 border border-blue-200 px-2 py-0.5 rounded hover:bg-blue-50">Review</button>
            </div>
        </div>
        <a href="#" class="text-xs text-blue-600 hover:underline mt-3 inline-block">Lihat semua tugas &rsaquo;</a>
    </div>
</div>
@endsection
