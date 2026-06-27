<?php

namespace App\Http\Controllers;

use App\Models\mst_jenis_iuran;
use App\Services\MstJenisIuranService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MstJenisIuranController extends Controller
{

    public function __construct(public MstJenisIuranService $mstJenisIuranService) {
        $this->mstJenisIuranService = $mstJenisIuranService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $query = mst_jenis_iuran::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'LIKE', "%{$search}%");
            })
            ->latest();
        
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
            'nama' => 'required|string|max:255',
            'nominal' => 'required',
            'periode' => 'required|in:bulanan,tahunan'
        ]);

        $this->mstJenisIuranService->createJenisIuran($validated);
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
        $data = mst_jenis_iuran::find($id);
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
            'nama' => 'required|string|max:255',
            'nominal' => 'required',
            'periode' => 'required|in:bulanan,tahunan'
        ]);

        $this->mstJenisIuranService->update($id, $validated);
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
            $this->mstJenisIuranService->delete($id);
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus jenis iuran: masih memiliki data terkait (tagihan)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
