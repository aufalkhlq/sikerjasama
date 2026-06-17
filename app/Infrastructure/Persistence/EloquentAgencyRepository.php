<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Contracts\AgencyRepository;
use App\Domain\DTOs\AgencyData;
use App\Models\MsAgency;
use App\Models\MsAgencyPic;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentAgencyRepository implements AgencyRepository
{
    public function create(AgencyData $data): void
    {
        DB::transaction(function () use ($data) {
            MsAgency::create([
                'name'       => $data->name,
                'npwp'       => $data->npwp,
                'nib'        => $data->nib,
                'address'    => $data->address,
                'scan_npwp'  => $data->scan_npwp,
                'scan_nib'   => $data->scan_nib,
                'scan_akta'  => $data->scan_akta,
                'status'     => $data->status,
                'created_by' => Auth::id(),
            ]);
        });
    }

    public function update(int $id, AgencyData $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $agency = MsAgency::findOrFail($id);
            $agency->update([
                'name'       => $data->name,
                'npwp'       => $data->npwp,
                'nib'        => $data->nib,
                'address'    => $data->address,
                'scan_npwp'  => $data->scan_npwp,
                'scan_nib'   => $data->scan_nib,
                'scan_akta'  => $data->scan_akta,
                'status'     => $data->status,
            ]);
        });
    }

    public function listAgency(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $q = MsAgency::with(['creator','pics']);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(function ($qq) use ($s) {
                $qq->where('name', 'like', "%{$s}%")
                    ->orWhere('npwp', 'like', "%{$s}%")
                    ->orWhere('nib',  'like', "%{$s}%");
            });
        }

        if (!empty($filters['status'])) {
            $q->where('status', $filters['status']);
        } else {
            $q->where('status', '!=', 'verified');
        }

        $sort = $filters['sort'] ?? 'id';
        $dir  = $filters['dir']  ?? 'desc';
        $q->orderBy($sort, $dir);

        return $q->paginate($perPage)->withQueryString();
    }

    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $q = User::with('agency');

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(function ($qq) use ($s) {
                $qq->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhereHas('agency', function ($a) use ($s) {
                        $a->where('name', 'like', "%{$s}%")
                            ->orWhere('npwp', 'like', "%{$s}%")
                            ->orWhere('nib',  'like', "%{$s}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $q->whereHas('agency', fn($a) => $a->where('status', $filters['status']));
        }

        if (!empty($filters['system_role'])) {
            $q->where('system_role', $filters['system_role']);
        }

        $sort = $filters['sort'] ?? 'id';
        $dir  = $filters['dir']  ?? 'desc';
        $q->orderBy($sort, $dir);

        return $q->paginate($perPage)->withQueryString();
    }

    public function delete(int $id): void
    {
        $m = MsAgency::find($id);
        if (! $m) throw new ModelNotFoundException("Agency {$id} not found");
        $m->delete();
    }

    public function assignPicToAgency(int $agencyId, int $userId, int $byUserId): void
    {
        DB::transaction(function () use ($agencyId, $userId) {
            $agency = MsAgency::findOrFail($agencyId);
            $find = User::where('institution',$agency->id)->pluck('id')->toArray();
            User::whereIn('id',$find)->update(['employment_status'=>'verified']);
            $agency->status = 'verified';
            $agency->save();
            $user = User::findOrFail($userId);

            // ensure user is an internal lecturer/dosen
            if ($user->system_role !== 'dosen') {
                throw new \InvalidArgumentException('User yang dipilih bukan dosen.');
            }

            // prevent duplicates
            MsAgencyPic::firstOrCreate([
                'ms_agency_id' => $agency->id,
                'user_id'      => $user->id,
            ]);


        });
    }

    public function updateStatus(int $agencyId, string $status, ?string $statusNote): void
    {
        DB::transaction(function () use ($agencyId, $status, $statusNote) {
            $allowed = ['unverified','verified','rejected'];
            if (!in_array($status, $allowed, true)) {
                throw new \InvalidArgumentException('Status tidak valid.');
            }
            $agency = MsAgency::findOrFail($agencyId);
            $agency->status = $status;
            $agency->status_note = $statusNote;
            $agency->save();
        });
    }
}
