<?php

namespace App\Imports;

use App\Models\RouterDevice;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class RouterDevicesImport implements OnEachRow, WithHeadingRow, WithValidation, SkipsEmptyRows, WithChunkReading
{
    public function onRow(Row $row): void
    {
        $data = $row->toArray();

        RouterDevice::updateOrCreate(
            ['nom_routeur' => $this->clean($data['nom_routeur'] ?? null)],
            [
                'type_routeur' => $this->normalizeType($data['type_routeur'] ?? null),
                'numero' => $this->clean($data['numero'] ?? null),
                'site' => $this->clean($data['site'] ?? null),
                'gouvernorat' => $this->clean($data['gouvernorat'] ?? null),
                'adresse_pop' => $this->clean($data['adresse_pop'] ?? null),
                'ip_management' => $this->clean($data['ip_management'] ?? null),
                'vendor' => $this->clean($data['vendor'] ?? null),
                'modele' => $this->clean($data['modele'] ?? null),
                'statut' => $this->normalizeStatus($data['statut'] ?? 'Actif'),
                'commentaire' => $this->clean($data['commentaire'] ?? null),
            ]
        );
    }

    public function rules(): array
    {
        return [
            '*.nom_routeur' => ['required', 'string', 'max:255'],
            '*.type_routeur' => ['required', Rule::in(RouterDevice::TYPES)],
            '*.numero' => ['nullable', 'integer', 'min:1'],
            '*.site' => ['required', 'string', 'max:255'],
            '*.gouvernorat' => ['required', 'string', 'max:255'],
            '*.adresse_pop' => ['nullable', 'string', 'max:255'],
            '*.ip_management' => ['nullable', 'ip', 'max:45'],
            '*.vendor' => ['nullable', 'string', 'max:255'],
            '*.modele' => ['nullable', 'string', 'max:255'],
            '*.statut' => ['nullable', Rule::in(RouterDevice::STATUSES)],
            '*.commentaire' => ['nullable', 'string'],
        ];
    }

    public function prepareForValidation($data, $index): array
    {
        $data['type_routeur'] = $this->normalizeType($data['type_routeur'] ?? null);
        $data['statut'] = $this->normalizeStatus($data['statut'] ?? 'Actif');

        return $data;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function normalizeType($value): ?string
    {
        $value = strtolower((string) $this->clean($value));

        return match ($value) {
            'abr' => 'ABR',
            'bng' => 'BNG',
            'edge business', 'edgebusiness' => 'Edge business',
            'edge voip', 'edgevoip' => 'Edge Voip',
            'fsi' => 'FSI',
            'core' => 'Core',
            default => $this->clean($value),
        };
    }

    private function normalizeStatus($value): string
    {
        $value = strtolower((string) $this->clean($value));

        return match ($value) {
            'reserve', 'reserved' => 'Reserve',
            'maintenance' => 'Maintenance',
            'hors service', 'hs' => 'Hors service',
            default => 'Actif',
        };
    }
}
