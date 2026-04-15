<?php

namespace App\Modules\Bookings\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Bookings\Services\BookingsService;
use App\Modules\Bookings\Requests\CreateBookingsRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Throwable;

class BookingsController extends Controller
{
    protected $bookingsService;

    public function __construct(BookingsService $bookingsService) {
        $this->bookingsService = $bookingsService;
    }

    public function detail(Request $request) 
    {
        try {
            $id = $request->id;
            $car = $this->bookingsService->getBookingDetail($id);

            return view('pages.bookings.index', ['car' => $car]);

        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CreateBookingsRequest $request, $id)
    {
        try {
            $validated = $request->validated();
            $bookingId = $this->bookingsService->storeBooking($validated);
            
            return redirect()->route('bookings.confirmation', $bookingId)->with('success', 'Booking submitted successfully!');

        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function confirmation($id)
    {
        try {
            $booking = $this->bookingsService->getBookingConfirmation($id);
            return view('pages.bookings.confirmation', ['booking' => $booking]);

            if (!$booking) {
                abort(404, 'Booking not found');
            }

             return view('pages.bookings.confirmation', ['booking' => $booking]);

        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}