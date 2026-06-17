<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Contracts\CooperationProposalRepository;
use App\Domain\DTOs\CooperationProposalData;
use App\Models\CooperationProposal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class EloquentCooperationProposalRepository implements CooperationProposalRepository
{
    public function create(CooperationProposalData $data): CooperationProposal
    {
        $created = null;

        DB::transaction(function () use ($data, &$created) {
            $code = $data->code ?: ('CP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)));

            $created = CooperationProposal::create([
                'code'              => $code,
                'name'              => $data->name,
                'field_cooperation' => $data->field_cooperation,
                'university'        => $data->university,
                'rekanan'           => $data->rekanan,
                'description'       => $data->description,
                'proposal_file'     => $data->proposal_file,
                'draft_file'        => $data->draft_file,
                'created_by'        => $data->created_by,
                'total'             => $data->university + $data->rekanan,
            ]);

            // Create initial status history via relationship (standard Eloquent)
            $created->statuses()->create([
                'status' => $created->status ?? 'review administrasi',
                'notes' => null,
                'created_by' => $data->created_by,
            ]);
        });

        return $created;
    }

    public function listByUser(int $userId, int $perPage = 10): \Illuminate\Pagination\LengthAwarePaginator
    {
        return CooperationProposal::where('created_by', $userId)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function listAll(int $perPage = 10, string|array|null $status = null): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = CooperationProposal::query()
            ->orderByDesc('id');

        // Jika status ada → filter
        if (!empty($status)) {
            if (is_array($status)) {
                $query->whereIn('status', $status);
            } else {
                // Jika string → where biasa
                $query->where('status', $status);
            }
        }

        $paginator = $query->paginate($perPage)->withQueryString();

        $paginator->getCollection()->transform(function ($p) {

            // convert model → array lengkap (id, name, university, status, proposal_file, created_by, dst.)
            $base = $p->toArray();

            $base['partner_name'] = optional(optional($p->creator)->agency)->name;
            $base['partner'] = optional(optional($p->creator))->name;
            $base['partner_pic'] = optional(optional($p->pic))->name;

            return $base;
        });

        return $paginator;
    }

    public function listByPlottedPic(int $userId, int $perPage = 10): \Illuminate\Pagination\LengthAwarePaginator
    {
        $paginator = CooperationProposal::with(['creator.agency'])
            ->where('plotted_pic', $userId)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $paginator->getCollection()->transform(function ($p) {

            // convert model → array lengkap (id, name, university, status, proposal_file, created_by, dst.)
            $base = $p->toArray();

            $base['partner_name'] = optional(optional($p->creator)->agency)->name;

            return $base;
        });

        return $paginator;
    }


    public function listAllNullPlotted(int $perPage = 10): \Illuminate\Pagination\LengthAwarePaginator
    {
        $paginator = CooperationProposal::with(['creator.agency'])
            ->whereNull('plotted_pic')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

// Transform: tambah partner_name TANPA menghapus atribut lain
        $paginator->getCollection()->transform(function ($p) {

            // convert model → array lengkap (id, name, university, status, proposal_file, created_by, dst.)
            $base = $p->toArray();

            $base['partner_name'] = optional(optional($p->creator)->agency)->name;

            return $base;
        });

        return $paginator;
    }

    public function delete(int $id, int $userId): void
    {
        $p = CooperationProposal::where('id', $id)
            ->where('created_by', $userId)
            ->first();
        if (! $p) {
            throw new ModelNotFoundException("CooperationProposal {$id} not found or not owned by user.");
        }
        $p->delete();
    }

    public function countsByStatusForUser(int $userId): array
    {
        $statuses = CooperationProposal::where('created_by', $userId)
            ->pluck('status')
            ->all();

        $counts = [
            'diajukan' => 0,
            'direvisi' => 0,
            'disetujui' => 0,
            'ditolak' => 0,
            'program_berjalan' => 0,
            'audit_keuangan' => 0,
        ];

        foreach ($statuses as $status) {
            $s = trim(mb_strtolower((string) $status));

            if ($s === '' || (strpos($s, 'menunggu') !== false && strpos($s, 'review') !== false && strpos($s, 'pic') !== false)) {
                $counts['diajukan']++;
            } elseif (strpos($s, 'revisi') !== false) {
                $counts['direvisi']++;
            } elseif (strpos($s, 'disetujui') !== false || strpos($s, 'setuju') !== false) {
                $counts['disetujui']++;
            } elseif (strpos($s, 'tolak') !== false) {
                $counts['ditolak']++;
            } elseif (strpos($s, 'program') !== false && strpos($s, 'berjalan') !== false) {
                $counts['program_berjalan']++;
            } elseif (strpos($s, 'audit') !== false && strpos($s, 'keuangan') !== false) {
                $counts['audit_keuangan']++;
            }
        }

        return $counts;
    }

    public function assignPic(int $proposalId, int $picUserId, int $actorUserId): void
    {
        DB::transaction(function () use ($proposalId, $picUserId, $actorUserId) {
            $proposal = CooperationProposal::lockForUpdate()->find($proposalId);
            if (! $proposal) {
                throw new ModelNotFoundException("CooperationProposal {$proposalId} not found");
            }
            if ($proposal->plotted_pic) {
                // already assigned, silently return (or throw if desired)
                return;
            }
            $proposal->plotted_pic = $picUserId;
            // optional: update status to reflect progress
            if (! str_contains(mb_strtolower($proposal->status ?? ''), 'pic')) {
                $proposal->status = 'ditugaskan ke PIC';
            }
            $proposal->save();

            $proposal->statuses()->create([
                'status' => $proposal->status,
                'notes' => null,
                'created_by' => $actorUserId,
            ]);
        });
    }

    public function findById(int $id): CooperationProposal
    {
        return CooperationProposal::findOrFail($id);
    }
}
