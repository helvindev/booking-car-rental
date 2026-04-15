<?php

namespace App\Modules\Bookings\Services;

use App\Modules\Bookings\Repositories\BookingsRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;
use Carbon\Carbon;
use App\Jobs\ProcessBookingStatusUpdate;
use Illuminate\Support\Facades\Cache;

class BookingsService
{
    protected $bookingsRepo;

    public function __construct(BookingsRepository $bookingsRepo)
    {
        $this->bookingsRepo = $bookingsRepo;
    }

    public function getBookingDetail($id)
    {
        try {
            $id     = (int) $id;
            $result = $this->bookingsRepo->getBookingDetail($id);

            if (!$result) {
                throw new NotFoundHttpException("Cars not found!");
            }

            return $result;

        } catch (Throwable $e) {
            throw new \RuntimeException('Error Get Detail Bookings');
        }
    }

    public function storeBooking(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                $booked = $this->bookingsRepo->checkCarBooked($data);

                if(!$booked) {
                    $result = $this->bookingsRepo->getBookingDetail($data['car_id']);

                    $startDate = Carbon::parse($data['start_date']);
                    $endDate   = Carbon::parse($data['end_date']);
                    $todalDays = $startDate->diffInDays($endDate);

                    $pricePerDay = $result['data']->price_per_day;
                    $totalPrice  = $pricePerDay * $todalDays;

                    $bookingData = [
                        'user_id'     => $data['user_id'],
                        'car_id'      => $data['car_id'],
                        'start_date'  => $data['start_date'],
                        'end_date'    => $data['end_date'],
                        'total_price' => $totalPrice,
                        'status'      => 'confirmed',
                    ];

                    $bookingId = $this->bookingsRepo->storeBooking($bookingData);
                    $this->bookingsRepo->updateAvailabilityStatus($bookingId, 'booked');

                    Cache::tags(['cars'])->flush();
                    ProcessBookingStatusUpdate::dispatch($result);

                    return $bookingId;
                } else {
                    return 'This car is currently booked!';
                }
            });
           

        } catch (Throwable $e) {
            throw new \RuntimeException('Error Create Bookings');
        }
    }

    public function getBookingConfirmation($id)
    {
        try {
            $id     = (int) $id;
            $result = $this->bookingsRepo->getBookingConfirmation($id);
            
            return $result;

        } catch (Throwable $e) {
            throw new \RuntimeException('Error Get Booking Confirmation');
        }
    }
}
