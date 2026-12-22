<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\LabClearanceLetter;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabClearanceController extends Controller
{
    public function show(Request $request): View
    {
        $student = $request->user();
        $loans = Loan::query()->where('nim', $student->nim)->latest()->get();
        $outstanding = $loans->whereIn('status', [
            MahasiswaLoanStatus::MENUNGGU,
            MahasiswaLoanStatus::DISETUJUI,
            MahasiswaLoanStatus::DIPINJAM,
        ]);
        $letters = LabClearanceLetter::query()->where('student_id', $student->id)->latest('issued_at')->get();

        return view('mahasiswa.clearance', compact('student', 'loans', 'outstanding', 'letters'));
    }

    public function download(Request $request, LabClearanceLetter $letter)
    {
        abort_unless($letter->student_id === $request->user()->id, 404);

        return response()->download(
            base_path('Template_Surat_Bebas_Lab.docx'),
            'Template_Surat_Bebas_Lab_'.$letter->nim.'.docx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        );
    }
}
