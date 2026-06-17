<?php

namespace App\Http\Controllers;

use App\Application\Agencies\CreateAgency;
use App\Application\Agencies\ListAgencies;
use App\Application\Users\UpdateUserPic;
use App\Domain\DTOs\UserPicData;
use App\Domain\Contracts\UserRepository;
use App\Http\Requests\RekananRequest;
use App\Http\Requests\UpdateUserPicRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AkunRekananController extends Controller
{
    private UserRepository $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    public function index(Request $request, ListAgencies $list): Response
    {
        $agencies = $list->handle($request->only('search','status','sort','dir','per_page'));

        return Inertia::render('Rekanan/Index', [
            'data' => $agencies,
            'filters'  => $request->only('search','status','sort','dir','per_page'),
        ]);
    }

    public function store(RekananRequest $request, CreateAgency $useCase): RedirectResponse
    {
        $v = $request->validated();

        $useCase->handle([
            'name'       => $v['name'],
            'npwp'       => $v['npwp'],
            'nib'        => $v['nib'],
            'address'    => $v['address'],
            'scan_npwp'  => $request->file('scan_npwp'),
            'scan_nib'   => $request->file('scan_nib'),
            'scan_akta'  => $request->file('scan_akta'),

            'pic'        => $request->input('pic')
        ]);

        return redirect()->route('akun-rekanan.index')
            ->with('success', 'Rekanan created successfully.');
    }

    public function updatePic(int $id, UpdateUserPicRequest $request, UpdateUserPic $uc): RedirectResponse
    {
        $v = $request->validated();

        $uc->handle(
            $id,
            new UserPicData(
                name: $v['name'],
                email: $v['email'],
                no_wa: $v['no_wa'] ?? null,
                password: $v['password'] ?? null
            )
        );

        return redirect()->route('akun-rekanan.index')->with('success', 'PIC berhasil diperbarui.');
    }

    /**
     * Remove the specified user (PIC) from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->users->delete($id);
        return redirect()->route('akun-rekanan.index')->with('success', 'Akun berhasil dihapus.');
    }
}
