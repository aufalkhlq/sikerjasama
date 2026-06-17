<?php

// app/Application/Agencies/CreateAgency.php
namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;
use App\Domain\Contracts\FileStorage;
use App\Domain\DTOs\AgencyData;
use App\Models\User; // <-- tambahkan
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Throwable;

final class CreateAgency
{
    private const FILE_MAP = ['scan_npwp'=>'npwp','scan_nib'=>'nib','scan_akta'=>'akta'];

    public function __construct(
        private AgencyRepository $agencies,
        private FileStorage $files
    ) {}

    public function handle(array $input): void
    {
        $stored = [];

        DB::beginTransaction();
        try {
            // Simpan file
            foreach (self::FILE_MAP as $field => $dir) {
                /** @var UploadedFile $f */
                $f = $input[$field];
                $stored[$field] = $this->files->store($f, $dir);
            }

            // Simpan rekanan (agency)
            $dto = new AgencyData(
                $input['name'],
                $input['npwp'],
                $input['nib'],
                $input['address'],
                $stored['scan_npwp'],
                $stored['scan_nib'],
                $stored['scan_akta'],
                'unverified'
            );

            // Buat MsAgency dan ambil ID-nya
            $agency = \App\Models\MsAgency::create([
                'name'       => $dto->name,
                'npwp'       => $dto->npwp,
                'nib'        => $dto->nib,
                'address'    => $dto->address,
                'scan_npwp'  => $dto->scan_npwp,
                'scan_nib'   => $dto->scan_nib,
                'scan_akta'  => $dto->scan_akta,
                'status'     => $dto->status,
            ]);

            // Simpan PIC (users)
            if (!empty($input['pic'])) {
                $pics = is_string($input['pic'])
                    ? json_decode($input['pic'], true)
                    : $input['pic'];

                foreach ($pics as $pic) {
                    User::create([
                        'name'         => $pic['name'],
                        'email'        => $pic['email'],
                        'password'     => Hash::make($pic['password']),
                        'no_wa'        => $pic['wa'],
                        'institution'  => $agency->id,
                        'system_role'  => 'rekanan',
                        'employment_status'  => 'unverified',
                    ]);
                }
            }

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            foreach ($stored as $p) {
                $this->files->delete($p);
            }
            throw $e;
        }
    }
}

