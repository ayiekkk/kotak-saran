<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $query = Report::with('division')
            ->where('status', 'accepted');

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        $reports = $query->get();

        return response()->json([
            'message' => 'Daftar laporan aktif berhasil diambil',
            'data' => $reports,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'required|string',
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $report = Report::create([
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'],
            'division_id' => $validated['division_id'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim',
            'data' => $report,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        $report->load('division');

        return response()->json([
            'message' => 'Detail laporan berhasil diambil',
            'data' => $report,
        ]);
    }

    public function accept(Request $request, Report $report)
    {
        $validated = $request->validate([
            'division_id' => 'sometimes|required|exists:divisions,id',
        ]);

        if ($report->status !== 'pending') {
            return response()->json([
                'message' => 'Laporan sudah diproses.'
            ], 422);
        }

        $divisionId = $validated['division_id'] ?? $report->division_id;

        if (!$divisionId) {
            return response()->json([
                'message' => 'Tentukan divisi sebelum menerima laporan.'
            ], 422);
        }

        $report->update([
            'division_id' => $divisionId,
            'status' => 'accepted',
        ]);

        $report->load('division');

        return response()->json([
            'message' => 'Laporan berhasil diterima.',
            'data' => $report,
        ]);
    }

    public function reject(Report $report)
    {
        if ($report->status !== 'pending') {
            return response()->json([
                'message' => 'Laporan sudah diproses',
            ], 422);
        }

        $report->delete();

        return response()->json([
            'message' => 'Laporan berhasil ditolak',
        ]);
    }

    public function mailbox()
    {
        $reports = Report::with('division')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar laporan Mailbox berhasil diambil',
            'data' => $reports
        ]);
    }
}
