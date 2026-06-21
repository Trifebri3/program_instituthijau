<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ProgramStage;
use App\Models\Registration;
use App\Models\RegistrationStageData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramApplyController extends Controller
{
    public function index(Request $request)
    {
        // --- FEATURE: ENGINE FILTER & SORTING NATIVE ---
        $query = Program::where('status', 'published');

        // Filter berdasarkan pencarian nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sorting Option
      // --- GANTI TOTAL MENJADI INI: ---
if ($request->sort === 'soonest') {
    $query->orderBy('end_date', 'asc');
} elseif ($request->sort === 'latest') {
    $query->orderBy('created_at', 'desc');
} else {
    $query->orderBy('id', 'desc'); // Default urut berdasarkan ID data terbaru (Aman & Gacor!)
}

        $activePrograms = $query->get();

        // Ambil data registrasi user lengkap dengan log stage datanya agar bisa di-render di Blade
        $userRegistrations = Registration::with(['stageData', 'currentStage'])
            ->where('user_id', auth()->id())
            ->get()
            ->keyBy('program_id');

        return view('pesertabiasa.program.index', compact('activePrograms', 'userRegistrations'));
    }

    public function showApply($id)
    {
        $program = Program::findOrFail($id);

        // Cari data pendaftaran existing milik user
        $registration = Registration::where('user_id', auth()->id())->where('program_id', $id)->first();

        // JIKA BELUM PERNAH DAFTAR: Buka Tahapan Urutan Ke-1 (Sequence 1)
        if (!$registration) {
            $currentStage = ProgramStage::where('program_id', $id)->where('sequence', 1)->first();

            if (!$currentStage) {
                return redirect()->route('programs.catalog')->with('error', 'Pendaftaran belum siap. Panitia belum menyusun kuesioner awal!');
            }

            return view('pesertabiasa.program.apply', compact('program', 'currentStage', 'registration'));
        }

        // JIKA SUDAH DAFTAR TAPI STATUSNYA GAGAL ATAU LULUS FINAL: Kunci Akses Form
        if ($registration->status !== 'process') {
            return redirect()->route('programs.catalog')->with('error', 'Siklus pendaftaran Anda untuk program ini telah selesai.');
        }

        // JIKA SEDANG BERPROSES: Ambil tahapan aktif yang ditunjuk oleh `current_stage_id`
        $currentStage = ProgramStage::where('program_id', $id)->findOrFail($registration->current_stage_id);

        // Cek apakah user sudah mengirim jawaban untuk tahap aktif ini?
        $stageData = RegistrationStageData::where('registration_id', $registration->id)
            ->where('program_stage_id', $currentStage->id)
            ->first();

        // Jika row stage data sudah ada DAN form_values tidak kosong, artinya dia sudah klik kirim dan sedang menunggu review admin
        if ($stageData && !empty($stageData->form_values)) {
            return redirect()->route('programs.catalog')->with('error', 'Anda sudah mengirimkan berkas untuk ' . $currentStage->name . '. Mohon tunggu penilaian panitia!');
        }

        return view('pesertabiasa.program.apply', compact('program', 'currentStage', 'registration'));
    }

    public function submitApply(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $registration = Registration::where('user_id', auth()->id())->where('program_id', $id)->first();

        // Tentukan tahap mana yang sedang diisi oleh user
        if (!$registration) {
            $currentStage = ProgramStage::where('program_id', $id)->where('sequence', 1)->firstOrFail();
        } else {
            $currentStage = ProgramStage::where('program_id', $id)->findOrFail($registration->current_stage_id);
        }

        $formSchema = $currentStage->form_schema ?? [];

        // --- VALIDASI FORM DINAMIS ---
        $rules = [];
        $messages = [];

        // Validasi harapan & motivasi jika pendaftaran baru (tahap awal)
        if (!$registration) {
            $rules['motivation'] = 'required|string|min:10|max:2000';
            $messages['motivation.required'] = 'Harapan & Motivasi wajib diisi untuk mengikuti program ini!';
            $messages['motivation.min'] = 'Harapan & Motivasi minimal berisi 10 karakter!';
        }

        foreach ($formSchema as $index => $field) {
            $fieldName = "field_" . $index;
            $rules[$fieldName] = $field['required'] ? 'required' : 'nullable';
            if ($field['type'] === 'file') {
                $rules[$fieldName] .= '|file|mimes:pdf,jpg,png,jpeg|max:3072';
            } else {
                $rules[$fieldName] .= '|string|max:1000';
            }
            $messages[$fieldName . '.required'] = "Isian '" . $field['name'] . "' wajib dipenuhi!";
        }
        $request->validate($rules, $messages);

        // --- PROSES SIMPAN TRANSACTION-SAFE ---
        DB::transaction(function() use ($request, $id, $registration, $currentStage, $formSchema) {
            $processedValues = [];

            foreach ($formSchema as $index => $field) {
                $fieldName = "field_" . $index;
                $value = $request->input($fieldName);

                if ($field['type'] === 'file' && $request->hasFile($fieldName)) {
                    $value = $request->file($fieldName)->store('program_submissions', 'public');
                }

                $processedValues[] = [
                    'field_name' => $field['name'],
                    'type' => $field['type'],
                    'value' => $value
                ];
            }

            // Jika pendaftaran baru (Tahap 1)
            if (!$registration) {
                $registration = Registration::create([
                    'user_id' => auth()->id(),
                    'program_id' => $id,
                    'current_stage_id' => $currentStage->id,
                    'status' => 'process',
                    'motivation' => trim($request->motivation)
                ]);

                RegistrationStageData::create([
                    'registration_id' => $registration->id,
                    'program_stage_id' => $currentStage->id,
                    'form_values' => $processedValues,
                    'status' => 'pending'
                ]);
            } else {
                // Jika mengisi form tahap lanjutan (Tahap 2, 3, dst)
                RegistrationStageData::updateOrCreate(
                    [
                        'registration_id' => $registration->id,
                        'program_stage_id' => $currentStage->id
                    ],
                    [
                        'form_values' => $processedValues,
                        'status' => 'pending'
                    ]
                );
            }
        });

        return redirect()->route('programs.catalog')->with('success', 'Berkas untuk ' . $currentStage->name . ' berhasil diunggah!');
    }
}
