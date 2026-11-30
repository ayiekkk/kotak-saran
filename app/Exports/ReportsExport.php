<?php

namespace App\Exports;

use App\Models\Report;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportsExport implements FromCollection, WithHeadings
{

    public function __construct(
        private $reports
    ) {}

    public function collection(): Collection
    {
        return $this->reports->map(function (Report $report) {
            return [
                'id' => $report->id,
                'title' => $report->title,
                'description' => $report->description,
                'division' => $report->division->name,
                'created_at' => $report->created_at
            ];
        });
    }

    public function headings(): array {
        return [
            'ID',
            'Judul',
            'Deskripsi',
            'Divisi',
            'Tanggal'
        ];
    }
}
