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

class RequestRekananController extends Controller
{

    public function index(Request $request,ListAgencies $listAgencies, UserRepository $userRepository): Response
    {
        $data['list_agency'] = $listAgencies->listAgency($request->only('search','status','sort','dir','per_page'));
        $data['dosen'] = $userRepository->findAllByRole('dosen');
        return Inertia::render('PengajuanRekanan/Index',$data);
    }

    public function assignPic(int $id, Request $request, AssignAgencyPic $useCase): RedirectResponse
    {
        $request->validate([
            'pic' => 'required|integer|exists:users,id',
        ]);

        $user = Auth::user();
        if (!($user instanceof User) || $user->system_role !== 'pimpinan') {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }

        $picUser = User::where('id', $request->input('pic'))
            ->where('system_role', 'dosen')
            ->first();

        if (! $picUser) {
            return redirect()->back()->with('error', 'User yang dipilih bukan dosen.');
        }

        $useCase->handle($id, (int)$picUser->id, (int)$user->id);

        return redirect()->back()->with('success', 'PIC internal berhasil ditugaskan.');
    }

    public function review(int $id, Request $request, ReviewAgencyUseCase $useCase, AssignAgencyPic $assignPic): RedirectResponse
    {
        $v = $request->validate([
            'status' => 'required|in:unverified,verified,rejected',
            'status_note' => 'nullable|string',
            'pics' => 'sometimes|array',
            'pics.*' => 'integer|exists:users,id',
        ]);

        $user = Auth::user();
        if (!($user instanceof User) || $user->system_role !== 'pimpinan') {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }

        // if approving and pics provided, assign them
        if (($v['status'] ?? null) === 'verified' && !empty($v['pics']) && is_array($v['pics'])) {
            $picIds = array_unique(array_map('intval', $v['pics']));
            foreach ($picIds as $uid) {
                $picUser = User::where('id', $uid)->where('system_role', 'dosen')->first();
                if ($picUser) {
                    $assignPic->handle($id, (int)$picUser->id, (int)$user->id);
                }
            }
        }

        $useCase->handle($id, $v['status'], $v['status_note'] ?? null);

        return redirect()->back()->with('success', 'Status pengajuan diperbarui.');
    }
}
