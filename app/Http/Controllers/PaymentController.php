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
use App\Models\CooperationProposalAudit;

class PaymentController extends Controller
{
    public function index(CooperationProposalRepository $repository): Response
    {
        $proposals = $repository->listAll(10,null);
        return Inertia::render('Payment/Index', [
            'proposals' => $proposals,
        ]);
    }

    public function saveVa(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'no_va' => 'required|string|max:255',
            'file_faktur_pajak_1' => 'nullable|file',
        ]);

        $proposal = CooperationProposal::findOrFail($id);

        $data = [
            'cooperation_proposal_id' => $proposal->id,
            'no_va' => $request->input('no_va'),
        ];

        if ($request->hasFile('file_faktur_pajak_1')) {
            $path = $request->file('file_faktur_pajak_1')->store('faktur_pajak_1', 'public');
            $data['file_faktur_pajak_1'] = $path;
        }

        CooperationProposalAudit::updateOrCreate(
            ['cooperation_proposal_id' => $proposal->id],
            $data
        );

        return redirect()->back();
    }

    public function saveTransfer(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'file_bukti_tf' => 'nullable|file',
            'file_faktur_pajak_2' => 'nullable|file',
        ]);

        $proposal = CooperationProposal::findOrFail($id);

        $data = [
            'cooperation_proposal_id' => $proposal->id,
        ];

        if ($request->hasFile('file_bukti_tf')) {
            $path = $request->file('file_bukti_tf')->store('bukti_transfer', 'public');
            $data['file_bukti_tf'] = $path;
        }

        if ($request->hasFile('file_faktur_pajak_2')) {
            $path2 = $request->file('file_faktur_pajak_2')->store('faktur_pajak_2', 'public');
            $data['file_faktur_pajak_2'] = $path2;
        }

        CooperationProposalAudit::updateOrCreate(
            ['cooperation_proposal_id' => $proposal->id],
            $data
        );

        // ambil ulang audit untuk cek kelengkapan data
        $audit = CooperationProposalAudit::where('cooperation_proposal_id', $proposal->id)->first();

        if (
            $audit &&
            $audit->no_va &&
            $audit->file_faktur_pajak_1 &&
            $audit->file_bukti_tf &&
            $audit->file_faktur_pajak_2
        ) {
            // update status utama di tabel cooperation_proposals
            $proposal->status = 'Dana telah ditransfer';
            // jika ada konsep step, bisa sesuaikan nilainya di sini
            $proposal->step = 4; // misal 4 = dana telah ditransfer
            $proposal->save();

            // simpan riwayat status
            CooperationProposalStatus::create([
                'cooperation_proposal_id' => $proposal->id,
                'status' => 'Dana telah ditransfer',
                'notes' => 'Kelengkapan pencairan dana (VA, faktur, bukti transfer) telah lengkap.',
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()->back();
    }
}
