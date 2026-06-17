<?php

namespace App\Http\Controllers;

use App\Application\CooperationProposals\CreateCooperationProposal;
use App\Domain\DTOs\CooperationProposalData;
use App\Domain\Contracts\CooperationProposalRepository;
use App\Models\CooperationProposal;
use App\Models\CooperationProposalStatus;
use App\Models\CooperationTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use App\Domain\Contracts\FileStorage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use App\Models\User;

class CooperationProposalController extends Controller
{
    public function index(CooperationProposalRepository $repository): Response
    {
        $proposals = $repository->listByUser(Auth::id());
        $statusCounts = $repository->countsByStatusForUser(Auth::id());
        return Inertia::render('Dashboard/Rekanan', [
            'proposals' => $proposals,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function create(): Response
    {
        // If you want to render a separate form page, otherwise handled by Vue
        return Inertia::render('Dashboard/Rekanan');
    }

    public function store(Request $request, CreateCooperationProposal $useCase, FileStorage $storage): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'bidang' => 'required|string|max:255',
            'sumber_univ' => 'required|numeric|min:0',
            'sumber_rekanan' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'proposal_file' => 'nullable|file|mimes:pdf|max:2048',
            'draft_file' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $storedPath = null;
        $uploaded = $request->file('proposal_file');
        if ($uploaded) {
            $storedPath = $storage->store($uploaded, 'file_proposal');
        }
        $draftStore = null;
        $draftUpload = $request->file('draft_file');
        if ($draftUpload) {
            $draftStore = $storage->store($uploaded, 'draft_file');
        }

        $data = new CooperationProposalData(
            code: null,
            name: $validated['title'],
            field_cooperation: $validated['bidang'],
            university: $validated['sumber_univ'],
            rekanan: $validated['sumber_rekanan'],
            description: $validated['description'] ?? null,
            proposal_file: $storedPath, // Handle file upload if needed
            draft_file: $draftStore, // Handle file upload if needed
            created_by: Auth::id(),
        );

        $useCase->handle($data);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan kerjasama berhasil dikirim.');
    }

    public function destroy(int $id, CooperationProposalRepository $repository): RedirectResponse
    {
        try {
            $repository->delete($id, Auth::id());
            return redirect()->back()->with('success', 'Pengajuan dihapus.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Pengajuan tidak ditemukan atau bukan milik Anda.');
        }
    }

    public function assignPic(int $id, Request $request, CooperationProposalRepository $repository): RedirectResponse
    {
        $request->validate([
            'pic' => 'required|integer|exists:users,id'
        ]);

        if (Auth::user()->system_role !== 'pimpinan') {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }

        $picUser = User::where('id', $request->input('pic'))
            ->where('system_role', 'dosen')
            ->first();
        if (! $picUser) {
            return redirect()->back()->with('error', 'User yang dipilih bukan dosen.');
        }

        try {
            $repository->assignPic($id, (int)$picUser->id, Auth::id());
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Proposal tidak ditemukan.');
        }

        return redirect()->back()->with('success', 'PIC berhasil ditugaskan.');
    }

    public function pencairan(Request $request)
    {
        $validated = $request->validate([
            'proposal_id' => 'required|integer|exists:cooperation_proposals,id',
            'note_keuangan' => 'nullable|string',
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,png,docx,xlsx',
            'kegiatan' => 'required|array',
            'kegiatan.*.judul' => 'required|string',
            'kegiatan.*.start_date' => 'required|date',
            'kegiatan.*.end_date' => 'required|date',
        ]);

        $proposal = CooperationProposal::findOrFail($validated['proposal_id']);

        // --- Upload file pendukung ---
        $path = null;
        if ($request->hasFile('file_pendukung')) {
            $path = $request->file('file_pendukung')->store('pendukung', 'public');
        }
        // --- Update proposal ---
        $proposal->update([
            'status' => 'proses di keuangan',
            'file_pendukung' => $path,
            'note_keuangan' => $validated['note_keuangan'],
        ]);

        // --- Insert timeline kegiatan ---
        foreach ($validated['kegiatan'] as $k) {
            CooperationTimeline::create([
                'judul' => $k['judul'],
                'start_date' => $k['start_date'],
                'end_date' => $k['end_date'],
                'cooperation_proposal_id' => $proposal->id
            ]);
        }

        CooperationProposalStatus::create([
            'cooperation_proposal_id' => $proposal->id,
            'status' => 'proses di keuangan',
            'created_by' => Auth::id()
        ]);

        return back()->with('success', 'Pencairan berhasil dikirim ke keuangan');
    }

    public function downloadPendukung($id)
    {
        $proposal = CooperationProposal::findOrFail($id);

        if (!$proposal->file_pendukung) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = storage_path('app/public/' . $proposal->file_pendukung);
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->download($path);
    }
}
