<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateDailyBookingReport extends Command
{
    protected $signature   = 'report:daily-bookings';
    protected $description = 'Generate daily booking summary report';

    public function handle()
    {
        $date = Carbon::today()->toDateString();

        $totalBookings = DB::table('trx_bookings')
            ->whereDate('created_at', $date)
            ->count();

        $bookingsByStatus = DB::table('trx_bookings')
            ->select('status', DB::raw('count(*) as total'))
            ->whereDate('created_at', $date)
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        
        $totalRevenue = DB::table('trx_bookings')
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->sum('total_price'); 

        DB::table('trx_daily_reports')->updateOrInsert(
            ['date' => $date],
            [
                'total_bookings' => $totalBookings,
                'booking_status' => json_encode($bookingsByStatus),
                'total_revenue' => $totalRevenue,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $this->info('Daily booking report generated for ' . $date);
    }
}