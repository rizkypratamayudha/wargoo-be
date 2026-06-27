<?php

namespace App\Http\Controllers;

use App\Services\TrPengeluaranService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TrPengeluaranController extends Controller
{
    public function __construct(public TrPengeluaranService $service)
    {
    }

    public function index(Request $request)
    {
        $data = $this->service->index($request);

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_pengeluaran_id' => 'required|exists:mst_kategori_pengeluaran,id',
            'deskripsi' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $data = $this->service->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengeluaran berhasil ditambahkan',
            'data' => $data,
        ], 201);
    }

    public function show($id)
    {
        $data = $this->service->show($id);
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori_pengeluaran_id' => 'required|exists:mst_kategori_pengeluaran,id',
            'deskripsi' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $data = $this->service->update($id, $validated);
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengeluaran berhasil diupdate',
            'data' => $data,
        ], 200);
    }

    public function destroy($id)
    {
        try {
            $data = $this->service->delete($id);
            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'data not found',
                    'data' => null,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengeluaran berhasil dihapus',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengeluaran: data memiliki keterkaitan dengan tabel lain',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
