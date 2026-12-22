<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabClearanceLetter;
use App\Models\Loan;
use App\Models\User;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LabClearanceController extends Controller
{
    public function show(User $student): View
    {
        abort_unless($student->hasRole('mahasiswa') && $student->nim, 404);

        $loans = Loan::query()->where('nim', $student->nim)->with('inventory')->latest()->get();
        $outstanding = $loans->whereIn('status', [
            MahasiswaLoanStatus::MENUNGGU,
            MahasiswaLoanStatus::DISETUJUI,
            MahasiswaLoanStatus::DIPINJAM,
        ]);

        return view('admin.clearance.show', [
            'student' => $student,
            'loans' => $loans,
            'outstanding' => $outstanding,
            'letters' => LabClearanceLetter::where('student_id', $student->id)->latest('issued_at')->get(),
        ]);
    }

    public function issue(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->hasRole('mahasiswa') && $student->nim, 404);

        $letter = DB::transaction(function () use ($request, $student): LabClearanceLetter {
            $outstanding = Loan::query()->where('nim', $student->nim)
                ->whereIn('status', [MahasiswaLoanStatus::MENUNGGU, MahasiswaLoanStatus::DISETUJUI, MahasiswaLoanStatus::DIPINJAM])
                ->lockForUpdate()->exists();
            abort_if($outstanding, 422, 'Surat belum dapat diterbitkan karena masih ada pengajuan atau barang yang belum dikembalikan.');

            $issuedAt = now();
            $letter = LabClearanceLetter::create([
                'student_id' => $student->id,
                'issued_by' => $request->user()->id,
                'student_name' => $student->name,
                'nim' => $student->nim,
                'address' => '',
                'letter_number' => '……/Lab. PTIK/'.str_pad((string) (LabClearanceLetter::whereYear('issued_at', $issuedAt->year)->count() + 1), 3, '0', STR_PAD_LEFT).'/'.$issuedAt->format('Y'),
                'issued_at' => $issuedAt,
            ]);

            return $letter;
        });

        return redirect()->route('admin.clearance.download', $letter)->with('success', 'Surat bebas laboratorium diterbitkan dan tercatat.');
    }

    public function download(LabClearanceLetter $letter)
    {
        return $this->downloadOfficialTemplate($letter);
    }

    private function downloadOfficialTemplate(LabClearanceLetter $letter)
    {
        return response()->download(
            base_path('Template_Surat_Bebas_Lab.docx'),
            'Template_Surat_Bebas_Lab_'.$letter->nim.'.docx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        );
    }
}
