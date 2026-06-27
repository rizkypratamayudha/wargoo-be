<?php

namespace App\Http\Controllers;

use App\Models\mst_kategori_pengeluaran;
use App\Services\MstKategoriPengeluaranService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MstKategoriPengeluaranController extends Controller
{

    public function __construct(public MstKategoriPengeluaranService $mstKategoriService)
    {
        $this->mstKategoriService = $mstKategoriService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = mst_kategori_pengeluaran::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'LIKE', "%{$search}%");
            })
            ->when($request->tipe, function ($query, $tipe) {
                $query->where("tipe", $tipe);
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
            'nama' => 'required|string|max:100',
            'tipe' => 'required|string|in:rutin,tidak_rutin',
        ]);

        $this->mstKategoriService->create($validated);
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
        $data = mst_kategori_pengeluaran::find($id);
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
            'nama' => 'required|string|max:100',
            'tipe' => 'required|string|in:rutin,tidak_rutin',
        ]);

        $this->mstKategoriService->update($id, $validated);
        return response()->json([
            'success' => true,
            'message' => 'updated successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->mstKategoriService->delete($id);
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori pengeluaran: masih memiliki data terkait (pengeluaran)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
