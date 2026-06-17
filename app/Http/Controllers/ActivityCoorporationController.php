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

class ActivityCoorporationController extends Controller
{
    public function index(CooperationProposalRepository $repository): Response
    {
        $proposals = $repository->listAll(10,'proses di keuangan');
        return Inertia::render('Audit/Index', [
            'proposals' => $proposals,
        ]);
    }
}
