<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTypeOfCooperationRequest;
use App\Http\Requests\UpdateTypeOfCooperationRequest;
use App\Models\TypeOfCooperation;
use App\Models\CooperationProposal;
use App\Models\CooperationTimeline;
use App\Models\TimelineDetail;
use App\Models\RincianPenggunaan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CooperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proposals = CooperationProposal::with([
                'timelines' => function ($q) {
                    $q->select('id', 'cooperation_proposal_id', 'judul', 'start_date', 'end_date', 'status')
                      ->with(['details' => function ($d) {
                          $d->select('id', 'timeline_id', 'content', 'file', 'created_at');
                      }]);
                },
                // ambil rincian penggunaan terakhir (jika ada)
                'rincianPenggunaan' => function ($q) {
                    $q->latest()->limit(1);
                },
            ])
            ->orderByDesc('created_at')
            ->get(['id', 'name as title', 'rekanan as partner', 'status','university as dana_univ','rekanan as dana_partner']);

        // hitung progress otomatis per proposal berdasarkan timeline yang selesai
        $proposals->transform(function ($proposal) {
            $total = $proposal->timelines->count();
            $done = $proposal->timelines->where('status', 'selesai')->count();
            $proposal->progress = $total > 0 ? round($done / $total * 100) : 0;
            return $proposal;
        });

        $berjalan = $proposals->filter(function ($p) {
            return $p->progress < 100; // masih berjalan
        })->values();

        $selesai = $proposals->filter(function ($p) {
            return $p->progress >= 100;
        });

        return Inertia::render('Cooperation/Index', [
            'berjalan' => $berjalan,
            'selesai' => $selesai,
        ]);
    }

    public function storeTimelineLog(Request $request, int $timelineId)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:5120',
            'status' => 'nullable|in:progress,selesai',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('timeline_logs', 'public');
        }

        TimelineDetail::create([
            'timeline_id' => $timelineId,
            'content' => $validated['content'],
            'file' => $path,
        ]);

        // jika ada status dikirim dari front-end, update CooperationTimeline
        if (!empty($validated['status'])) {
            CooperationTimeline::whereKey($timelineId)->update([
                'status' => $validated['status'],
            ]);
        }

        // Kembali ke halaman sebelumnya, Inertia akan me-refresh data sehingga history log tampil
        return back()->with('success', 'Log kegiatan berhasil disimpan.');
    }

    public function storeRincianPenggunaan(Request $request, CooperationProposal $proposal)
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string',
            'file' => 'nullable|file',
        ]);

        $data = [
            'cooperation_proposal_id' => $proposal->id,
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('rincian_penggunaan', 'public');
        }

        // jika sudah ada, update; kalau belum, buat baru
        $existing = RincianPenggunaan::where('cooperation_proposal_id', $proposal->id)->first();
        if ($existing) {
            $existing->update($data);
        } else {
            RincianPenggunaan::create($data);
        }

        return back()->with('success', 'Rincian penggunaan dana berhasil disimpan.');
    }
}
