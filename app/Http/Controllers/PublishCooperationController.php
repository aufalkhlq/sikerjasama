<?php

namespace App\Http\Controllers;

use App\Application\Agencies\CreateAgency;
use App\Application\Agencies\ListAgencies;
use App\Application\Agencies\AssignAgencyPic;
use App\Application\Agencies\ReviewAgency as ReviewAgencyUseCase;
use App\Application\Users\UpdateUserPic;
use App\Domain\DTOs\UserPicData;
use App\Domain\Contracts\UserRepository;
use App\Http\Requests\RekananRequest;
use App\Http\Requests\UpdateUserPicRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CooperationProposal;

class PublishCooperationController extends Controller
{

    public function index(): Response
    {
        $proposals = CooperationProposal::with(['creator','pic'])
            ->where('status', '!=', 'selesai')
            ->get();


        return Inertia::render('PublishCooperation/Index', [
            'proposals' => $proposals,
        ]);
    }

    public function publish(CooperationProposal $proposal): RedirectResponse
    {
        $proposal->update(['status' => 'selesai']);

        return back()->with('success', 'Kerjasama berhasil dikonfirmasi dan diterbitkan.');
    }
}
