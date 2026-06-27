<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(public DashboardService $service)
    {
    }

    public function summary(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $data = $this->service->getSummary((int) $year);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function detail(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
            'month' => 'required|integer|between:1,12',
        ]);

        $data = $this->service->getDetailBulan(
            (int) $request->year,
            (int) $request->month
        );

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
