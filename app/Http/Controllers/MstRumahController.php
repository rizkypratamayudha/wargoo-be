<?php

namespace App\Http\Controllers;

use App\Models\mst_rumah;
use App\Services\MstRumahService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MstRumahController extends Controller
{

    public function __construct(public MstRumahService $mstRumahService)
    {
        $this->mstRumahService = $mstRumahService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = mst_rumah::with('hunian')
            ->when($request->search, function ($query, $search) {
                $query->where('nomor_rumah', 'LIKE', "%{$search}%")
                    ->orWhere('alamat', 'LIKE', "%{$search}%");
            })
            ->when($request->kategori, function ($query, $kategori) {
                $query->where('kategori', $kategori);
            })
            ->latest();

        // Jika ada param page, pakai pagination, jika tidak ambil semua
        $data = $request->has('page')
            ? $query->paginate(10)
            : $query->get();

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
            'nomor_rumah' => 'required|integer|unique:mst_rumah,nomor_rumah',
            'alamat' => 'required|string|max:255',
            'kategori' => 'required|in:tetap,non_tetap'
        ]);

        $this->mstRumahService->createRumah($validated);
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
        $data = mst_rumah::find($id);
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
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nomor_rumah' => 'required|integer|unique:mst_rumah,nomor_rumah,' . $id,
            'alamat' => 'required|string|max:255',
            'kategori' => 'required|in:tetap,non_tetap'
        ]);

        $this->mstRumahService->updateRumah($id, $validated);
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
            $this->mstRumahService->deleteRumah($id);
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus rumah: masih memiliki data terkait (hunian, tagihan, atau pembayaran)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
