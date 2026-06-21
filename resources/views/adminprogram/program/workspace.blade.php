@extends('adminprogram.layouts.app')

@section('title', 'Workspace Pengelolaan Program')

@section('content')
<div class="py-6 max-w-7xl mx-auto space-y-6 px-4 sm:px-6 lg:px-8">

    <!-- Top Header Panel -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md uppercase tracking-wide">Operational Workspace (Native Engine)</span>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight mt-2">{{ $program->name }}</h1>
            <p class="text-xs text-slate-400 mt-1">Gubernansi alur bertingkat dan pembuatan formulir dinamis murni Controller.</p>
        </div>
        <div>
            <a href="{{ route('adminprogram.programs.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold rounded-xl transition border">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>


<form action="{{ route('adminprogram.programs.toggle', $program->id) }}" method="POST" style="display: inline-block;">
    @csrf
    @if($program->is_open)
        <button type="submit" 
                onclick="return confirm('Apakah Anda yakin ingin MENUTUP pendaftaran program ini secara paksa?')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-lg shadow-sm transition-all uppercase tracking-wider">
            Tutup Pendaftaran
        </button>
    @else
        <button type="submit" 
                onclick="return confirm('Apakah Anda yakin ingin MEMBUKA KEMBALI pendaftaran program ini?')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition-all uppercase tracking-wider">
            Buka Pendaftaran
        </button>
    @endif
</form>

    <!-- Master Session Alert Handle -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold shadow-sm flex items-center">
            <span>✨ {{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-medium space-y-1 shadow-sm">
            <span class="font-bold block mb-1">⚠️ Terjadi Kendala Input Data:</span>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <!-- ROW GRID 1: MANAGEMENT TAHAPAN STAGES -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- PANEL KIRI: Form Create ATAU Edit Stage -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-50 h-fit">
            <div class="flex items-center space-x-2 pb-3 border-b mb-4">
                <span class="text-sm font-bold text-slate-800">{{ $editingStage ? 'Ubah Atribut Tahapan' : 'Buat Tahapan Baru' }}</span>
            </div>

            <form action="{{ $editingStage ? route('adminprogram.workspace.stage.update', [$program->id, $editingStage->id]) : route('adminprogram.workspace.stage.store', $program->id) }}" method="POST" class="space-y-4">
                @csrf
                @if($editingStage) @method('PATCH') @endif

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500">Nama Tahapan</label>
                    <input type="text" name="name" value="{{ old('name', $editingStage ? $editingStage->name : '') }}" placeholder="Cth: Seleksi Berkas Administrasi" class="w-full p-2.5 mt-1 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500">Tgl Mulai</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $editingStage ? $editingStage->start_date : '') }}" class="w-full p-2.5 mt-1 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500">Tgl Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $editingStage ? $editingStage->end_date : '') }}" class="w-full p-2.5 mt-1 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 text-emerald-800">Template Pesan Lolos</label>
                    <textarea name="pass_announcement" placeholder="Tuliskan draf isi pengumuman kelolosan..." class="w-full p-2.5 mt-1 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500" rows="2">{{ old('pass_announcement', $editingStage ? $editingStage->pass_announcement : '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 text-rose-800">Template Pesan Gagal</label>
                    <textarea name="fail_announcement" placeholder="Tuliskan draf isi penolakan berkas..." class="w-full p-2.5 mt-1 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500" rows="2">{{ old('fail_announcement', $editingStage ? $editingStage->fail_announcement : '') }}</textarea>
                </div>

                <div class="flex space-x-2 pt-1">
                    @if($editingStage)
                        <a href="{{ route('adminprogram.programs.workspace', $program->id) }}" class="flex-1 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl border text-center flex items-center justify-center">Batal</a>
                    @endif
                    <button type="submit" class="flex-grow py-2.5 bg-gradient-to-r from-emerald-600 to-green-700 text-white font-bold text-xs rounded-xl hover:from-emerald-700 shadow-md">
                        {{ $editingStage ? 'Simpan Perubahan' : 'Simpan Tahapan' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- PANEL KANAN: Daftar Rangkaian Alur / Timeline -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 lg:col-span-2 space-y-4">
            <h4 class="text-sm font-bold text-slate-800 flex items-center">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></span>
                Struktur Urutan Rangkaian Program
            </h4>

            @if($stages->isEmpty())
                <p class="text-xs text-slate-400 italic text-center py-10 bg-slate-50 rounded-xl border border-dashed">Belum ada rangkaian tahapan alur yang dibentuk.</p>
            @else
                <div class="relative border-l-2 border-emerald-100 pl-6 ml-3 space-y-4">
                    @foreach($stages as $stg)
                        <div class="relative bg-slate-50/70 p-4 rounded-xl border {{ ($managingStage && $managingStage->id === $stg->id) ? 'border-emerald-500 ring-1 ring-emerald-500 bg-emerald-50/10' : 'border-slate-100' }} flex justify-between items-center hover:bg-slate-50 transition shadow-2xs">
                            <span class="absolute -left-9 top-4 flex h-6 w-6 items-center justify-center rounded-full bg-white text-xs font-extrabold text-emerald-700 border border-emerald-200 shadow-3xs">
                                {{ $stg->sequence }}
                            </span>

                            <div>
                                <h5 class="font-bold text-slate-800 text-sm leading-tight">{{ $stg->name }}</h5>
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded mt-1.5 inline-block shadow-3xs">
                                    ⏱️ {{ date('d M Y', strtotime($stg->start_date)) }} s/d {{ date('d M Y', strtotime($stg->end_date)) }}
                                </span>
                            </div>

                            <div class="flex items-center space-x-1.5">
                                <a href="{{ route('adminprogram.programs.workspace', [$program->id, 'manage_stage_id' => $stg->id]) }}#form-builder-workspace" class="px-3 py-1.5 bg-gradient-to-r {{ ($managingStage && $managingStage->id === $stg->id) ? 'from-slate-700 to-slate-800' : 'from-emerald-600 to-emerald-700' }} text-white text-xs font-bold rounded-xl transition flex items-center shadow-xs">
                                    🛠️ Kelola Form ({{ count($stg->form_schema ?? []) }})
                                </a>

                                <a href="{{ route('adminprogram.programs.workspace', [$program->id, 'edit_stage_id' => $stg->id]) }}" class="p-1.5 text-slate-400 hover:text-emerald-700 transition" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>

                                <form action="{{ route('adminprogram.workspace.stage.delete', [$program->id, $stg->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membuang tahapan ini dari rangkaian program?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-300 hover:text-rose-600 transition" title="Hapus Tahapan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- PANEL TENGAH: DAFTAR REVIEW DOKUMEN & KELULUSAN PESERTA (DENGAN PAGINATION) -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="flex items-center space-x-2 mb-4 pb-2 border-b">
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
            <h3 class="text-sm font-bold text-slate-800">Daftar Review Dokumen & Kelulusan Peserta</h3>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-100">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="p-3.5">Nama Peserta / Email</th>
                        <th class="p-3.5">Tahapan Berjalan</th>
                        <th class="p-3.5">Status Seleksi</th>
                        <th class="p-3.5">ID Induk Program</th>
                        <th class="p-3.5 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($applicants as $app)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-3.5">
                                <div class="font-bold text-slate-800">{{ $app->user->name ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-400 font-medium mt-0.5">{{ $app->user->email ?? 'N/A' }}</div>
                            </td>
                            <td class="p-3.5 font-semibold text-slate-700">
                                {{ $app->currentStage?->name ?? 'Siklus Berakhir' }}
                                <div class="text-[10px] text-slate-400 font-medium mt-0.5">Sequence Tahap: {{ $app->currentStage?->sequence ?? '-' }}</div>
                            </td>
                            <td class="p-3.5">
                                @if($app->status === 'process')
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">ON PROCESS</span>
                                @elseif($app->status === 'passed')
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">PASSED FINAL</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-rose-50 text-rose-700 border border-rose-200">FAILED</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-mono font-bold text-emerald-800 tracking-wide">
                                {{ $app->final_id_number ?? '-' }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($app->status === 'process' && $app->current_stage_id)
                                    <a href="{{ route('adminprogram.programs.applicant.show', [$program->id, $app->id]) }}" class="px-3 py-1.5 bg-gradient-to-r from-emerald-600 to-green-700 text-white text-xs font-bold rounded-xl hover:from-emerald-700 shadow-xs">
                                        🔍 Periksa Submisi Berkas
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic font-medium">Review Ditutup</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400 italic text-xs">
                                Belum ada berkas pendaftaran masuk dari peserta untuk program ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- LINK PAGINATION LINK (Efisien & Ringan) -->
        <div class="mt-4">
            {{ $applicants->links() }}
        </div>
    </div>

    <!-- ROW GRID 2: INTERNAL STAGE FORM BUILDER (WORKSPACE FORMULIR KUSTOM) -->
    <div id="form-builder-workspace" class="pt-2">
        @if(!$managingStage)
            <div class="bg-white p-8 text-center text-slate-400 italic rounded-2xl border border-dashed border-slate-200 text-xs shadow-2xs">
                💡 Silakan klik tombol <span class="font-bold text-emerald-700">"🛠️ Kelola Form"</span> pada salah satu susunan rangkaian alur di atas untuk mulai merakit isi kuesioner kustom pendaftaran.
            </div>
        @else
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-6">
                <!-- Workspace Form Header -->
                <div class="border-b pb-3 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase font-mono">Stage Form Builder Workspace</span>
                        <h4 class="text-sm font-bold text-slate-800 mt-1">Form Desainer Tahap: <span class="text-emerald-700 font-extrabold">{{ $managingStage->name }}</span></h4>
                    </div>
                    <a href="{{ route('adminprogram.programs.workspace', $program->id) }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold">✕ Sembunyikan Workspace</a>
                </div>

                <!-- List Field Terpasang -->
                <div class="space-y-2.5">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Input Aktif Pengisian Berkas:</span>
                    @if(empty($managingStage->form_schema))
                        <p class="text-xs text-slate-400 italic p-4 bg-slate-50 rounded-xl border border-dashed border-slate-200">Tahap kompetisi ini belum memiliki kolom pengisian berkas. Pasang atribut baru di bawah.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($managingStage->form_schema as $index => $item)
                                <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100 flex justify-between items-center shadow-3xs">
                                    <div class="text-xs font-bold text-slate-700 flex items-center">
                                        <span class="text-emerald-600 mr-2 text-sm">📎</span>
                                        <span>{{ $item['name'] }}</span>
                                        <span class="ml-2 text-[8px] font-black bg-white px-1.5 py-0.5 border rounded text-slate-400 uppercase tracking-wider">{{ $item['type'] }}</span>
                                        @if($item['required']) <span class="text-rose-500 ml-1.5 font-bold">* Wajib</span> @endif
                                    </div>

                                    <form action="{{ route('adminprogram.workspace.field.delete', [$program->id, $managingStage->id, $index]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-300 hover:text-rose-600 font-bold text-xs p-1 transition-colors">✕</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Form Pembuat/Pemasang Field Baru -->
                <form action="{{ route('adminprogram.workspace.field.store', [$program->id, $managingStage->id]) }}" method="POST" class="p-4 bg-gradient-to-br from-emerald-50/20 to-white border border-emerald-100 rounded-2xl space-y-3 pt-3">
                    @csrf
                    <span class="block text-xs font-bold uppercase text-emerald-950">Pasang Atribut Input Komponen Baru</span>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Bidang Dokumen</label>
                            <input type="text" name="new_field_name" placeholder="Cth: Dokumen Portofolio / Surat Rekomendasi" class="w-full p-2 border border-slate-200 bg-white rounded-xl text-xs focus:ring-1 focus:ring-emerald-500 shadow-3xs" required>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Tipe Tampilan</label>
                            <select name="new_field_type" class="w-full p-2 border border-slate-200 bg-white rounded-xl text-xs focus:ring-1 focus:ring-emerald-500 text-slate-700 shadow-3xs">
                                <option value="text">Input Deskripsi Teks Singkat</option>
                                <option value="file">Upload Berkas Berkas (PDF/Gambar)</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between bg-white p-2 border border-slate-200 rounded-xl h-[34px] shadow-3xs">
                            <label class="flex items-center text-[11px] font-bold text-slate-600 cursor-pointer pl-1 select-none">
                                <input type="checkbox" name="new_field_required" value="1" class="rounded text-emerald-600 focus:ring-emerald-500 border-slate-200 mr-1.5 w-3.5 h-3.5 shadow-3xs" checked> Wajib Diisi
                            </label>
                            <button type="submit" class="bg-gradient-to-r from-emerald-600 to-green-700 text-white px-4 py-1 rounded-lg text-xs font-extrabold shadow-sm hover:from-emerald-700 transition">
                                + Pasang Field
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- GATEKEEPER CONFIGURATION -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase font-mono">Gatekeeper Configuration</span>
            <h4 class="text-sm font-bold text-slate-800 mt-1">Form Biodata Wajib Program</h4>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Rakit formulir kustom (Angka, File, Teks) yang wajib diisi peserta sebelum mereka bisa mengakses Dashboard Internal Program Kerja.</p>
        </div>

        <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-100">
            <form action="{{ route('adminprogram.workspace.biodata.store', $program->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Nama Atribut</label>
                    <input type="text" name="field_name" placeholder="Cth: Ukuran Baju / Upload Surat Pernyataan" class="w-full p-2 border rounded-xl text-xs bg-white" required>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[11px] font-bold text-slate-500 uppercase">Tipe Data</label>
                        <select name="field_type" class="w-full p-2 border rounded-xl text-xs bg-white text-slate-700">
                            <option value="text">Teks Deskriptif</option>
                            <option value="number">Nilai Angka / Nomor</option>
                            <option value="file">Unggahan File (PDF/Image)</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-center pt-4">
                        <label class="text-xs font-bold text-slate-600 flex items-center cursor-pointer">
                            <input type="checkbox" name="is_required" value="1" class="rounded text-emerald-600 mr-1" checked> Wajib Isi
                        </label>
                    </div>
                </div>
                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-sm">
                    + Pasang Kolom Wajib
                </button>
            </form>
        </div>

        <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
            <span class="block text-[11px] font-bold text-slate-400 uppercase">Formulir Teraktif saat ini:</span>
            @forelse($biodataSchemas as $schema)
                <div class="p-2 bg-white rounded-lg border border-slate-100 flex justify-between items-center text-xs shadow-3xs">
                    <div class="font-semibold text-slate-700 truncate max-w-[150px]">
                        📌 {{ $schema->field_name }} <span class="text-[9px] text-slate-400 uppercase">({{ $schema->field_type }})</span>
                    </div>
                    <form action="{{ route('adminprogram.workspace.biodata.delete', [$program->id, $schema->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 font-bold hover:bg-rose-50 px-1.5 py-0.5 rounded">✕</button>
                    </form>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada form kustom biodata tambahan. Dashboard program saat ini terbuka bebas untuk semua pendaftar.</p>
            @endforelse
        </div>
    </div>


<div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100 mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase font-mono">Academic Transcripts Configuration</span>
            <h4 class="text-sm font-bold text-slate-800 mt-1">Rancangan E-Raport & JP</h4>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Tentukan beban Jam Pelajaran (JP) dan tuliskan kriteria kompetensi penilaian secara bebas (dipisah tanda koma). Judul nilai ini akan otomatis menjadi kolom raport pengisian nilai peserta.</p>
        </div>

        <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-100 md:col-span-2 space-y-4">
            <form action="{{ route('adminprogram.workspace.academic.schema', $program->id) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div>
                        <label class="text-[11px] font-bold text-slate-500 uppercase">Beban Durasi (JP)</label>
                        <input type="number" name="total_hours" value="{{ $program->total_hours ?? 32 }}" class="w-full p-2 border rounded-xl text-xs bg-white font-bold text-slate-800" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-500 uppercase">Daftar Judul Kriteria Nilai <span class="text-emerald-700">(Pisah dengan koma)</span></label>
                        <input type="text" name="raw_criteria" value="{{ !empty($program->score_schema) ? implode(', ', $program->score_schema) : '' }}" placeholder="Cth: Logika Dasar, UI/UX Design, Ketepatan Tugas, Ujian Akhir" class="w-full p-2 border rounded-xl text-xs bg-white text-slate-800 font-semibold" required>
                    </div>
                </div>
                <div class="flex justify-between items-center border-t pt-2 border-slate-200/60">
                    <div class="text-[10px] text-slate-400 font-medium">Judul Aktif: <span class="text-slate-700 font-bold">{{ !empty($program->score_schema) ? count($program->score_schema) : 0 }} Kriteria</span></div>
                    <button type="submit" class="px-4 py-1.5 bg-slate-800 hover:bg-black text-white font-bold text-xs rounded-xl uppercase tracking-wider shadow-sm">
                        🔒 Kunci Format Raport
                    </button>
                </div>
            </form>

            <form action="{{ route('adminprogram.workspace.certificate.upload', $program->id) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-dashed grid grid-cols-1 sm:grid-cols-3 gap-2 items-center">
                @csrf
                <div class="text-xs font-bold text-slate-700">🖼️ Base PNG Piagam Program:</div>
                <input type="file" name="program_certificate" class="p-1 border rounded-lg text-xs bg-white cursor-pointer w-full sm:col-span-1" accept="image/png" required>
                <button type="submit" class="py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg uppercase tracking-wide">Upload PNG</button>
            </form>
        </div>
    </div>

    
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase font-mono">Broadcasting Engine</span>
            <h4 class="text-sm font-bold text-slate-800 mt-1">Siarkan Instruksi Baru</h4>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Terbitkan maklumat atau intruksi darurat. Pengumuman otomatis dikirimkan ke email peserta serta mengunci paksa tampilan dashboard mereka sampai dibaca sah!</p>
        </div>

        <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-100 md:col-span-2 space-y-3">
            <form action="{{ route('adminprogram.workspace.announcement.store', $program->id) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-500 uppercase">Judul Pengumuman</label>
                        <input type="text" name="title" placeholder="Cth: Link Zoom Pembukaan Kelas / Perubahan Aturan" class="w-full p-2 border rounded-xl text-xs bg-white" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-slate-500 uppercase">Derajat Sifat</label>
                        <select name="type" class="w-full p-2 border rounded-xl text-xs bg-white text-slate-700">
                            <option value="info">Info Standar</option>
                            <option value="instruction">Instruksi Wajib Baca (Blocker)</option>
                            <option value="warning">Peringatan Darurat</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Isi Pesan Siaran</label>
                    <textarea name="content" placeholder="Tuliskan petunjuk operasional di sini secara jelas..." class="w-full p-2 border rounded-xl text-xs bg-white" rows="3" required></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-black text-white font-bold text-xs rounded-xl transition shadow-sm uppercase tracking-wider">
                        📣 Kirim & Broadcast Email
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- POS PELAYANAN GTU CONFIGURATION & LIST -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100 mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded uppercase font-mono">Pos Pelayanan GTU Engine</span>
            <h4 class="text-sm font-bold text-slate-800 mt-1">Pos Pelayanan GTU &amp; Konsultasi</h4>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Admin program wajib memasukkan email resmi. Ketika ada peserta yang mengajukan konsultasi atau pertanyaan, notifikasi akan dikirim langsung ke email ini, dan Anda bisa menjawabnya di sebelah kanan.</p>
            
            <form action="{{ route('adminprogram.workspace.gtu.email', $program->id) }}" method="POST" class="mt-4 space-y-3 p-4 bg-slate-50 border rounded-2xl">
                @csrf
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase block mb-1">Email Pos Pelayanan (Wajib)</label>
                    <input type="email" name="gtu_email" value="{{ $program->gtu_email }}" placeholder="Cth: admin.gtu@instituthijau.or.id" class="w-full p-2 border border-slate-200 bg-white rounded-xl text-xs text-slate-800 focus:ring-1 focus:ring-emerald-500 shadow-3xs" required>
                </div>
                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-sm uppercase tracking-wider">
                    💾 Simpan Email GTU
                </button>
            </form>
        </div>

        <div class="md:col-span-2 space-y-4">
            <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Konsultasi Masuk dari Peserta:</span>
            
            @if($consultations->isEmpty())
                <p class="text-xs text-slate-400 italic p-6 bg-slate-50 rounded-2xl border border-dashed text-center">Belum ada pertanyaan atau konsultasi masuk dari peserta.</p>
            @else
                <div class="space-y-4 max-h-96 overflow-y-auto pr-1">
                    @foreach($consultations as $cons)
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl space-y-3 shadow-3xs">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-500">{{ $cons->user->name }} ({{ $cons->user->email }})</span>
                                    <h5 class="text-xs font-bold text-slate-800 mt-0.5">Subjek: {{ $cons->subject }}</h5>
                                </div>
                                @if($cons->status === 'pending')
                                    <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-amber-100 text-amber-800 border uppercase">Mencari Solusi</span>
                                @else
                                    <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-emerald-100 text-emerald-800 border uppercase">Dijawab</span>
                                @endif
                            </div>
                            
                            <p class="text-xs text-slate-600 leading-relaxed bg-white p-3 rounded-xl border border-slate-100 whitespace-pre-wrap">{{ $cons->question }}</p>
                            
                            @if($cons->reply)
                                <div class="bg-emerald-50/50 p-3 rounded-xl border border-emerald-100 text-xs">
                                    <span class="font-bold text-emerald-950 block mb-1">Jawaban Admin:</span>
                                    <p class="text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $cons->reply }}</p>
                                    <span class="text-[9px] text-slate-400 mt-1 block">Dijawab pada: {{ $cons->answered_at ? $cons->answered_at->format('d M Y H:i') : '-' }}</span>
                                </div>
                            @endif

                            {{-- Form to Reply or Edit Reply --}}
                            <details class="group">
                                <summary class="text-xs text-emerald-700 hover:text-emerald-800 font-bold cursor-pointer list-none flex items-center gap-1 select-none">
                                    <span>{{ $cons->reply ? '📝 Ubah Jawaban' : '💬 Berikan Jawaban' }}</span>
                                    <svg class="w-3.5 h-3.5 transform group-open:rotate-180 transition text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </summary>
                                <form action="{{ route('adminprogram.workspace.gtu.reply', [$program->id, $cons->id]) }}" method="POST" class="mt-3 space-y-2 pt-2 border-t border-slate-200/50">
                                    @csrf
                                    <textarea name="reply" placeholder="Tuliskan jawaban solusi untuk peserta..." class="w-full p-2.5 border rounded-xl text-xs bg-white text-slate-800 focus:ring-1 focus:ring-emerald-500" rows="3" required>{{ $cons->reply }}</textarea>
                                    <div class="flex justify-end">
                                        <button type="submit" class="px-4 py-1.5 bg-slate-800 hover:bg-black text-white font-bold text-xs rounded-lg uppercase tracking-wider">
                                            Kirim Jawaban
                                        </button>
                                    </div>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>


@endsection
