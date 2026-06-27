<?php

namespace App\Http\Controllers;

use App\Models\mst_penghuni;
use App\Services\MstPenghuniService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MstPenghuniController extends Controller
{
    public function __construct(public MstPenghuniService $mstPenghuniService)
    {
        $this->mstPenghuniService = $mstPenghuniService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = mst_penghuni::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_lengkap', 'LIKE', "%{$search}%")
                    ->orWhere('no_telepon', 'LIKE', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status_penghuni', $status);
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
            'nama_lengkap' => 'required|string|max:255',
            'status_penghuni' => 'required|in:tetap,kontrak',
            'no_telepon' => 'required|string|max:20',
            'status_pernikahan' => 'required|in:menikah,belum_menikah',
            'foto_ktp' => 'required|file|image|max:2048',
        ]);

        $this->mstPenghuniService->createPenghuni($validated);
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
        $data = mst_penghuni::find($id);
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
        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'status_penghuni' => 'required|in:tetap,kontrak',
            'no_telepon' => 'required|string|max:20',
            'status_pernikahan' => 'required|in:menikah,belum_menikah',
        ];

        if ($request->hasFile('foto_ktp')) {
            $rules['foto_ktp'] = 'required|file|image|max:2048';
        }

        $validated = $request->validate($rules);

        $data = $this->mstPenghuniService->updatePenghuni($id, $validated);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'data not found',
                'data' => null
            ], 404);
        }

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
        try {
            $this->mstPenghuniService->deletePenghuni($id);
            return response()->json([
                'success' => true,
                'message' => 'deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus penghuni: masih memiliki data terkait (hunian, tagihan, atau pembayaran)',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
