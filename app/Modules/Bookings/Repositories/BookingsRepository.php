<?php
namespace App\Modules\Bookings\Repositories;

use Illuminate\Support\Facades\DB;
use App\Helpers\QueryHelper;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class BookingsRepository
{
    public function getBookingDetail($id)
    {
        $car = DB::table('mst_cars')
            ->select('id', 'name', 'brand', 'price_per_day')
            ->where('availability_status', '=', 'available')
            ->where('id', '=', $id)
            ->first();
            
        return [
            'data' => $car,
        ];
    }

    public function checkCarBooked(array $data)
    {
        $booked = DB::table('trx_bookings')
            ->where('car_id', $data['car_id'])
            ->where('status', 'confirmed')
            ->where(function ($query) use ($data) {
                $query->where('start_date', '<=', $data['end_date'])
                    ->where('end_date', '>=', $data['start_date']);
            })
            ->first();

        return [
            'data' => $booked,
        ];
    }

    public function storeBooking(array $data)
    {
        return DB::table('trx_bookings')->insertGetId([
            'user_id'     => $data['user_id'],
            'car_id'      => $data['car_id'],
            'start_date'  => Carbon::parse($data['start_date'])->format('Y-m-d'),
            'end_date'    => Carbon::parse($data['end_date'])->format('Y-m-d'),
            'total_price' => $data['total_price'],
            'status'      => $data['status'],
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    public function getBookingConfirmation($id)
    {
        $booking = DB::table('trx_bookings')
            ->join('mst_cars', 'trx_bookings.car_id', '=', 'mst_cars.id')
            ->join('mst_users', 'trx_bookings.user_id', '=', 'mst_users.id')
            ->select('trx_bookings.*', 'mst_cars.name as car_name', 'mst_cars.brand', 'mst_users.name as user_name', 'mst_users.email')
            ->where('trx_bookings.id', $id)
            ->first();

        return [
            'data' => $booking,
        ];
    }

    public function updateAvailabilityStatus($id, $status)
    {
        $car = DB::table('mst_cars')
            ->where('id', $id)
            ->update([
                'availability_status' => $status
            ]);

        return [
            'data' => $car,
        ];
    }
}
