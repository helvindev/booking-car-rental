<?php
namespace App\Modules\Cars\Repositories;

use Illuminate\Support\Facades\DB;
use App\Helpers\QueryHelper;

class CarsRepository
{
    public function getPaginatedCars(int $perPage = 12, int $page = 1, array $filters = [])
    {
        $offset = ($page - 1) * $perPage;

        $query = DB::table('mst_cars')
            ->select('id', 'name', 'brand', 'price_per_day', 'availability_status');

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        if (!empty($filters['price_range'])) {
            $priceRange = explode('-', $filters['price_range']);
            if (count($priceRange) == 2) {
                $min = (int) $priceRange[0];
                $max = (int) $priceRange[1];
                $query->whereBetween('price_per_day', [$min, $max]);
            }
        }

        if (!empty($filters['availability_status'])) {
            $query->where('availability_status', $filters['availability_status']);
        }

        $total = $query->count();

        $cars = $query
            ->offset($offset)
            ->limit($perPage)
            ->get();

        return [
            'data'         => $cars,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => ceil($total / $perPage),
        ];
    }
}
