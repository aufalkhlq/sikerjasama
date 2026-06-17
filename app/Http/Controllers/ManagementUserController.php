<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\UserRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ManagementUserController extends Controller
{
    public function index(UserRepository $userRepository)
    {
        $data['users'] = $userRepository->paginateByRole('dosen', 10);

        return Inertia::render('Management/User/Index',$data);
    }
}

