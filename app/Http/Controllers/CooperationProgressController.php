<?php

namespace App\Http\Controllers;

use App\Models\CooperationProposal;
use App\Models\ListKegiatan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CooperationProgressController extends Controller
{
    public function index()
    {
        $proposals = CooperationProposal::with(['listKegiatan' => function ($q) {
            $q->latest('id');
        }])->get()->map(function ($p) {
            $last = $p->listKegiatan->first();

            return [
                'id' => $p->id,
                'title' => $p->name,
                'partner' => optional($p->agency)->agency_name ?? '-',
                'progress' => (int) optional($last)->progress ?? 0,
                'last_report' => $last ? [
                    'activities' => $last->kegiatan,
                    'progress' => (int) $last->progress,
                    'file_url' => $last->file ? asset('storage/' . $last->file) : null,
                ] : null,
            ];
        });

        return Inertia::render('Cooperation/ProgressReport', [
            'proposals' => $proposals,
        ]);
    }

    public function store(Request $request, CooperationProposal $proposal)
    {
        $data = $request->validate([
            'activities' => ['required', 'string'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'evidence' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $filePath = null;
        if ($request->hasFile('evidence')) {
            $filePath = $request->file('evidence')->store('progress-evidence', 'public');
        }

        ListKegiatan::create([
            'cooperation_proposal_id' => $proposal->id,
            'progress' => $data['progress'],
            'kegiatan' => $data['activities'],
            'file' => $filePath,
        ]);

        // optional: simpan juga ke kolom total agar sinkron dengan tempat lain yang pakai total
        $proposal->update(['total' => $data['progress']]);

        return redirect()->route('cooperation-progress.index')
            ->with('success', 'Laporan progres berhasil dikirim.');
    }
}
