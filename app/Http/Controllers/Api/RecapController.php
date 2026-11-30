<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recap;
use App\Services\RecapService;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class RecapController extends Controller
{

    public function __construct(
        private RecapService $recapService
    ) {}

    public function export(Request $request)
    {
        try {
            $recap = $this->recapService->export(
                $request->user()->id
            );

            return response()->json([
                'message' => 'Rekap berhasil dibuat.',
                'data' => $recap,
            ], 201);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Terjadi kesalahan saat membuat rekap.',
            ], 500);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recaps = Recap::with([
            'user:id,name,username',
            'recapDivisions.division:id,name'
        ])->latest()->get();

        return response()->json([
            'message' => 'Riwayat rekap berhasil diambil',
            'data' => $recaps
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recap $recap)
    {
        $recap->load([
            'user:id,name,username',
            'recapDivisions.division:id,name',
            'recapDivisions.recapReports.report',
        ]);

        return response()->json([
            'message' => 'Detail rekap berhasil diambil',
            'data' => $recap
        ]);
    }
}
