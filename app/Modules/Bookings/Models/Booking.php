<?php

namespace App\Modules\Bookings\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\BookingFactory;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'trx_bookings';

    protected $fillable = [
        'user_id',
        'car_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
    ];

    protected static function newFactory()
    {
        return BookingFactory::new();
    }
}
