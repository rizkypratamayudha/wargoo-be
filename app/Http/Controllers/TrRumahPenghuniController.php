<?php

namespace App\Http\Controllers;

use App\Models\tr_rumah_penghuni;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TrRumahPenghuniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = tr_rumah_penghuni::query()
            ->with(['rumah', 'penghuni'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('rumah', function ($q) use ($search) {
                    $q->where('nomor_rumah', 'LIKE', "%{$search}%");
                })
                    ->orWhereHas('penghuni', function ($q) use ($search) {
                        $q->where('nama_lengkap', 'LIKE', "%{$search}%");
                    });
            })
            ->when($request->status, function ($query, $status) use ($request) {
                $today = now()->startOfDay();

                if ($status === 'aktif') {
                    $query->where(function ($q) use ($today) {
                        $q->whereNull('tanggal_selesai')
                            ->orWhere('tanggal_selesai', '>', $today->copy()->addDays(30));
                    });
                } elseif ($status === 'berakhir') {
                    $query->where('tanggal_selesai', '<', $today);
                } elseif ($status === 'mendekati_berakhir') {
                    $query->where('tanggal_selesai', '>=', $today)
                        ->where('tanggal_selesai', '<=', $today->copy()->addDays(30));
                }
            })
            ->when($request->rumah_id, function ($query, $rumahId) {
                $query->where('rumah_id', $rumahId);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rumah_id' => 'required|exists:mst_rumah,id',
            'penghuni_id' => 'required|exists:mst_penghuni,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        tr_rumah_penghuni::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'created successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = tr_rumah_penghuni::with(['rumah', 'penghuni'])->find($id);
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

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'rumah_id' => 'required|exists:mst_rumah,id',
            'penghuni_id' => 'required|exists:mst_penghuni,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $data = tr_rumah_penghuni::find($id);
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

        $data->update($validated);
        $data->load(['rumah', 'penghuni']);

        return response()->json([
            'success' => true,
            'message' => 'updated successfully',
            'data' => $data
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = tr_rumah_penghuni::find($id);
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

        try {
            $data->delete();
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus hunian: masih memiliki data terkait (tagihan atau pembayaran)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
