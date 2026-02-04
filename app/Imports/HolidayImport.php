<?php


namespace App\Imports;

use App\Models\Holiday;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class HolidayImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Holiday([
            'name' => $row['name'] ?? null,
            'date' => isset($row['date']) ? Carbon::parse($row['date']) : null,
            'type' => $row['type'] ?? null,
            'year' => $row['year'] ?? null,
            'description' => $row['description'] ?? null,
        ]);
    }
}
