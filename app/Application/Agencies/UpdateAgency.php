<?php

namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;
use App\Domain\Contracts\FileStorage;
use App\Domain\DTOs\AgencyData;
use Illuminate\Http\UploadedFile;
use Throwable;

final class UpdateAgency
{
    public function __construct(
        private AgencyRepository $agencies,
        private FileStorage $files
    ) {}

    public function handle(int $id, array $input): void
    {
        $stored = [];

        try {
            foreach (['scan_npwp' => 'npwp', 'scan_nib' => 'nib', 'scan_akta' => 'akta'] as $field => $dir) {
                /** @var UploadedFile|null $file */
                $file = $input[$field] ?? null;
                if ($file) {
                    $stored[$field] = $this->files->store($file, $dir);
                } else {
                    $stored[$field] = $input[$field.'_old'] ?? null; // pakai file lama
                }
            }

            $dto = new AgencyData(
                name: $input['name'],
                npwp: $input['npwp'],
                nib: $input['nib'],
                address: $input['address'],
                scan_npwp: $stored['scan_npwp'],
                scan_nib: $stored['scan_nib'],
                scan_akta: $stored['scan_akta'],
                status: $input['status'] ?? 'unverified',
            );

            $this->agencies->update($id, $dto);
        } catch (Throwable $e) {
            foreach ($stored as $p) {
                $this->files->delete($p);
            }
            throw $e;
        }
    }
}
