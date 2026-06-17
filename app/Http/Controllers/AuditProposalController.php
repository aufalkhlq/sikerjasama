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

class AuditProposalController extends Controller
{
    public function index(CooperationProposalRepository $repository): Response
    {
        $proposals = $repository->listAll(10,null);
        return Inertia::render('Audit/Index', [
            'proposals' => $proposals,
        ]);
    }

    public function approve($id): RedirectResponse
    {
        try {
            $proposal = CooperationProposal::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return back()->with('error', 'Proposal tidak ditemukan.');
        }

        // 1. Update status utama proposal
        $proposal->status = 'proses pencairan dana';
        $proposal->save();

        // 2. Insert ke tabel statuses
        CooperationProposalStatus::create([
            'cooperation_proposal_id' => $proposal->id,
            'status' => 'proses pencairan dana',
            'created_by' => Auth::id()
        ]);

        return back()->with('success', 'Proposal berhasil disetujui dan diproses ke pencairan dana.');
    }

}
