<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\CooperationProposalRepository;
use App\Http\Requests\StoreTypeOfCooperationRequest;
use App\Http\Requests\UpdateTypeOfCooperationRequest;
use App\Models\TypeOfCooperation;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TaskListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CooperationProposalRepository $repository)
    {
        $userId = auth()->id();

        $data['proposals'] = $repository->listByPlottedPic($userId);

        return Inertia::render('TaskList/Index',$data);
    }
}
