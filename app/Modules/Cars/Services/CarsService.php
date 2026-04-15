<?php

namespace App\Modules\Cars\Services;

use App\Modules\Cars\Repositories\CarsRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CarsService
{
    protected $carsRepo;

    public function __construct(CarsRepository $carsRepo)
    {
        $this->carsRepo = $carsRepo;
    }

    public function getPaginatedCars(int $perPage = 12, int $page = 1, array $filters = [])
    {
        $filterKey = md5(json_encode($filters));
        $cacheKey  = "cars_page_{$page}_per_{$perPage}_filters_{$filterKey}";

        \Log::info('[' . Carbon::now()->toDateTimeString() . '] Fetching from REDIS cache: ' . $cacheKey);

        return Cache::tags(['cars'])->remember($cacheKey, now()->addMinutes(10), function () use ($perPage, $page, $filters) {
            \Log::info('[' . Carbon::now()->toDateTimeString() . '] Fetching from DATABASE, not cache');
            
            return $this->carsRepo->getPaginatedCars($perPage, $page, $filters);
        });
    }
}
