<?php

namespace App\Modules\Cars\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cars\Services\CarsService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Throwable;

class CarsController extends Controller
{
    protected $carsService;

    public function __construct(CarsService $carsService) {
        $this->carsService = $carsService;
    }

    public function index(Request $request) 
    {
        try {
            $perPage = 12;
            $page    = $request->input('page', 1);
            
            $filters = [
                'brand'               => $request->input('brand'),
                'price_range'         => $request->input('price_range'),
                'availability_status' => $request->input('availability_status', 'available'),
            ];

            $cars = $this->carsService->getPaginatedCars($perPage, $page, $filters);
            
            if ($request->ajax()) {
                return view('pages.cars.paginate', ['cars' => $cars])->render();
            }

            return view('pages.cars.index', ['cars' => $cars]);

        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
