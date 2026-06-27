<?php

namespace App\Http\Controllers;

use App\Models\tr_pembayaran;
use App\Services\TrPembayaranService;
use Illuminate\Http\Request;

class TrPembayaranController extends Controller
{
    public function __construct(public TrPembayaranService $service)
    {
    }

    public function index(Request $request)
    {
        $data = $this->service->index($request);

        return response()->json([
            'success' => true,
            'message' => 'get data successfully',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $data = $this->service->show($id);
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
}
