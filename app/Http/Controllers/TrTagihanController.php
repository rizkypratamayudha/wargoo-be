<?php

namespace App\Http\Controllers;

use App\Models\tr_tagihan;
use App\Services\TrTagihanService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TrTagihanController extends Controller
{
    public function __construct(public TrTagihanService $trTagihanService)
    {
        $this->trTagihanService = $trTagihanService;
    }

    public function index(Request $request)
    {
        $data = tr_tagihan::query()
            ->with(['rumah', 'penghuni', 'jenisIuran'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('rumah', function ($q) use ($search) {
                    $q->where('nomor_rumah', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('penghuni', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'LIKE', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->periode, function ($query, $periode) {
                $query->where('periode', $periode);
            })
            ->latest('periode')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = tr_tagihan::with(['rumah', 'penghuni', 'jenisIuran'])->find($id);
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data
        ], 200);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|date',
            'jenis_iuran_ids' => 'required|array|min:1',
            'jenis_iuran_ids.*' => 'exists:mst_jenis_iuran,id',
        ]);

        $result = $this->trTagihanService->generateTagihan(
            $validated['periode'],
            $validated['jenis_iuran_ids']
        );

        return response()->json([
            'success' => true,
            'message' => "Berhasil generate {$result['created']} tagihan, {$result['skipped']} dilewati (sudah ada)",
            'data' => $result
        ], 201);
    }

    public function bayar(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
        ]);

        $data = $this->trTagihanService->bayarTagihan($id, $validated);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil',
            'data' => $data
        ], 200);
    }

    public function batalBayar($id)
    {
        $data = $this->trTagihanService->batalBayar($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran dibatalkan',
            'data' => $data
        ], 200);
    }

    public function destroy($id)
    {
        try {
            $this->trTagihanService->deleteTagihan($id);
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus tagihan: masih memiliki data terkait (pembayaran)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
