<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\AgencyRepository;
use App\Domain\Contracts\CooperationProposalRepository;
use App\Domain\Contracts\UserRepository;
use App\Models\CooperationProposal;
use App\Models\CooperationProposalStatus;
use App\Models\KelengkapanProposal;
use App\Models\MsDeparment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request, CooperationProposalRepository $repository, UserRepository $userRepository): Response|RedirectResponse
    {
        $perPage = (int)($request->query('per_page', 10));
        $statusCounts = $repository->countsByStatusForUser(Auth::id());
        if(Auth::user()->system_role == 'dosen') {
            return redirect()->route('tasklist.index');
        }
        if(Auth::user()->system_role == 'pimpinan' || Auth::user()->system_role == null){
            $proposals = $repository->listAllNullPlotted($perPage);

            $dosens = User::where('system_role', 'dosen')
                ->withCount('plottedProposals')
                ->paginate(10, ['*'], 'dosens_page')
                ->withQueryString();

            return Inertia::render('Dashboard/Pimpinan', [
                'proposals' => $proposals,
                'statusCounts' => $statusCounts,
                'dosens'=> $dosens
            ]);
        }elseif(Auth::user()->system_role == 'admin'){
            $proposals = $repository->listAll(10, 'review administrasi');

            return Inertia::render('Dashboard/Admin', [
                'proposals' => $proposals,
                'statusCounts' => $statusCounts,
            ]);
        }

        $proposals = $repository->listByUser(Auth::id(), $perPage);

        return Inertia::render('Dashboard/Index', [
            'proposals' => $proposals,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function detail($id, CooperationProposalRepository $repository)
    {
        $proposal = $repository->findById($id);

        $depatment = MsDeparment::all();

        $kelengkapan = KelengkapanProposal::where('cooperation_proposal_id', $id)
            ->get()
            ->map(function ($item) {
                return [
                    'label' => $item->judul,
                    'checked' => (bool) $item->is_checked
                ];
            });

        return Inertia::render('Dashboard/Admin/Detail', [
            'proposal' => $proposal,
            'departments' => $depatment,
            'kelengkapan' => $kelengkapan
        ]);
    }

    public function saveKelengkapan(Request $request)
    {
        $data = $request->validate([
            'proposal_id' => 'required|exists:cooperation_proposals,id',
            'department_id' => 'required|exists:ms_departments,id',
            'checklist' => 'required|array',
            'note' => 'nullable|string'
        ]);

        // Simpan checklist
        foreach ($data['checklist'] as $item) {
            KelengkapanProposal::updateOrCreate(
                [
                    'cooperation_proposal_id' => $data['proposal_id'],
                    'judul' => $item['label']
                ],
                [
                    'is_checked' => $item['checked']
                ]
            );
        }

        // Update proposal
        CooperationProposal::where('id', $data['proposal_id'])
            ->update([
                'department_id' => $data['department_id'],
                'status' => 'menunggu review pic',
                'step'  => 2
            ]);

        CooperationProposalStatus::create([
            'cooperation_proposal_id' => $data['proposal_id'],
            'status' => 'menunggu review pic',
            'notes' => $data['note'] ?? null,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('dashboard');
    }
}
