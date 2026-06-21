@extends('pesertabiasa.layouts.app')

@section('title', 'Formulir Aplikasi Registrasi')

@section('content')
<div class="py-6 max-w-3xl mx-auto space-y-6 px-4 sm:px-6">

    <div>
        <a href="{{ route('programs.catalog') }}" class="inline-flex items-center text-xs bg-white text-slate-600 px-3.5 py-2 rounded-xl hover:bg-slate-50 transition font-bold border shadow-3xs">
            &larr; Kembali ke Katalog
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="border-b pb-4 mb-6">
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md uppercase tracking-wider font-mono">Dynamic Form Pipeline</span>
            <h3 class="text-xl font-extrabold text-slate-800 tracking-tight mt-2.5">{{ $program->name }}</h3>
            <p class="text-xs text-slate-400 mt-1">Tahapan Aktif: <span class="font-bold text-slate-700">{{ $currentStage->name }}</span></p>
        </div>

        <form action="{{ route('program.apply.store', $program->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            @if(!$registration)
                <div class="mb-5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Harapan &amp; Motivasi Mengikuti Program <span class="text-rose-500 font-black">*</span>
                    </label>
                    <textarea name="motivation" 
                              placeholder="Tuliskan harapan dan motivasi Anda mengikuti program ini secara rinci..." 
                              class="w-full p-2.5 border @error('motivation') border-rose-300 bg-rose-50/10 @else border-slate-200 @enderror rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 transition" 
                              rows="4" 
                              required>{{ old('motivation') }}</textarea>
                    @error('motivation')
                        <span class="text-xs text-rose-600 font-semibold mt-1.5 block flex items-center">
                            ⚠️ {{ $message }}
                        </span>
                    @enderror
                </div>
            @endif

            @forelse($currentStage->form_schema as $index => $field)
                @php $inputName = "field_" . $index; @endphp

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        {{ $field['name'] }}
                        @if($field['required']) <span class="text-rose-500 font-black">*</span> @endif
                    </label>

                    @if($field['type'] === 'text')
                        <input type="text"
                               name="{{ $inputName }}"
                               value="{{ old($inputName) }}"
                               placeholder="Ketikkan jawaban Anda disini..."
                               class="w-full p-2.5 border @error($inputName) border-rose-300 bg-rose-50/10 @else border-slate-200 @enderror rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 transition"
                               {{ $field['required'] ? 'required' : '' }}>

                    @elseif($field['type'] === 'file')
                        <input type="file"
                               name="{{ $inputName }}"
                               class="w-full p-2 border @error($inputName) border-rose-300 bg-rose-50/10 @else border-slate-200 @enderror rounded-xl text-xs file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition"
                               {{ $field['required'] ? 'required' : '' }}
                               accept=".pdf,.jpg,.png,.jpeg">
                        <span class="text-[10px] text-slate-400 block mt-1">Ekstensi dokumen sah: PDF, JPG, PNG (Maksimal ukuran: 3MB)</span>
                    @endif

                    @error($inputName)
                        <span class="text-xs text-rose-600 font-semibold mt-1.5 block flex items-center">
                            ⚠️ {{ $message }}
                        </span>
                    @enderror
                </div>
            @empty
                <div class="p-6 bg-slate-50 text-slate-500 text-xs rounded-xl border border-dashed border-slate-200 text-center font-medium">
                    Tahapan pendaftaran ini tidak membutuhkan unggahan dokumen suplemen tambahan. Anda diizinkan langsung mengirim form pengajuan.
                </div>
            @endforelse

            <div class="pt-5 border-t flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-green-700 hover:from-emerald-700 hover:to-green-800 text-white font-bold rounded-xl shadow-md shadow-emerald-50 transition-all text-xs uppercase tracking-wider">
                    Kirim Berkas Registrasi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
