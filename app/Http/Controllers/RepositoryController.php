<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\CooperationProposalRepository;
use App\Http\Requests\StoreTypeOfCooperationRequest;
use App\Http\Requests\UpdateTypeOfCooperationRequest;
use App\Models\TypeOfCooperation;
use Inertia\Inertia;
use Inertia\Response;

class RepositoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CooperationProposalRepository $repository): Response
    {
        $proposals = $repository->listAll(10,'selesai');
        return Inertia::render('Repository/Index',[
            'proposals' => $proposals,
        ]);
    }
}
