<?php

namespace App\Services;

use App\Exports\ReportsExport;
use App\Models\Recap;
use App\Models\RecapDivision;
use App\Models\RecapReport;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Throwable;

class RecapService
{
    public function export(int $userId): Recap
    {
        $reports = Report::with('division')
            ->where('status', 'accepted')
            ->get();

        if ($reports->isEmpty()) {
            throw new RuntimeException(
                'Tidak ada laporan aktif untuk diekspor.'
            );
        }

        if ($reports->contains(
            fn ($report) => $report->division_id === null
        )) {
            throw new RuntimeException(
                'Ada laporan yang belum memiliki divisi.'
            );
        }

        $reportsByDivision = $reports->groupBy('division_id');
        $generatedFiles = [];

        try {
            // Buat file Excel untuk setiap divisi
            foreach ($reportsByDivision as $divisionId => $divisionReports) {
                $fileName = 'recap_' . Str::uuid() . '.xlsx';
                $filePath = 'recaps/' . $fileName;

                $stored = Excel::store(
                    new ReportsExport($divisionReports),
                    $filePath,
                    'local'
                );

                if (!$stored) {
                    throw new RuntimeException(
                        "Gagal membuat file Excel divisi {$divisionId}."
                    );
                }

                $generatedFiles[$divisionId] = $filePath;
            }

            // Simpan data rekap ke database
            $recap = DB::transaction(function () use (
                $userId,
                $reports,
                $reportsByDivision,
                $generatedFiles
            ) {
                $reportIds = $reports->pluck('id');

                // Lock laporan agar tidak diproses oleh export lain
                $lockedReports = Report::whereIn('id', $reportIds)
                    ->where('status', 'accepted')
                    ->lockForUpdate()
                    ->get();

                if ($lockedReports->count() !== $reports->count()) {
                    throw new RuntimeException(
                        'Ada laporan yang sudah berubah. Silakan ulangi export.'
                    );
                }

                $recap = Recap::create([
                    'user_id' => $userId,
                    'period_start' => $reports->min('created_at'),
                    'period_end' => $reports->max('created_at'),
                    'exported_at' => now(),
                ]);

                foreach ($reportsByDivision as $divisionId => $divisionReports) {
                    $recapDivision = RecapDivision::create([
                        'recap_id' => $recap->id,
                        'division_id' => $divisionId,
                        'file_path' => $generatedFiles[$divisionId],
                    ]);

                    foreach ($divisionReports as $report) {
                        RecapReport::create([
                            'recap_division_id' => $recapDivision->id,
                            'report_id' => $report->id,
                        ]);
                    }
                }

                // Archive semua laporan yang sudah masuk rekap
                $updated = Report::whereIn('id', $reportIds)
                    ->where('status', 'accepted')
                    ->update([
                        'status' => 'archived',
                    ]);

                if ($updated !== $reports->count()) {
                    throw new RuntimeException(
                        'Gagal mengarsipkan seluruh laporan.'
                    );
                }

                return $recap;
            });

            return $recap->load(
                'recapDivisions.division'
            );

        } catch (Throwable $e) {
            // Jika proses gagal, hapus file Excel yang sudah sempat dibuat
            Storage::disk('local')->delete(
                array_values($generatedFiles)
            );

            throw $e;
        }
    }
}