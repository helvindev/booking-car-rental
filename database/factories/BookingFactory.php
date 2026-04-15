<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\Cars\Models\Car;
use App\Modules\Users\Models\User;
use App\Modules\Bookings\Models\Booking;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $endDate   = $this->faker->dateTimeBetween($startDate, '+2 months');
        
        // Hitung total price (misal: harga per hari * jumlah hari)
        // Kita ambil harga mobil secara acak dan kalikan dengan lama sewa
        $car = Car::inRandomOrder()->first();
        $days = $endDate->diff($startDate)->days ?: 1; // minimal 1 hari

        return [
            'user_id'     => User::inRandomOrder()->first()->id,
            'car_id'      => $car->id,
            'start_date'  => $startDate->format('Y-m-d'),
            'end_date'    => $endDate->format('Y-m-d'),
            'total_price' => $car->price_per_day * $days,
            'status'      => $this->faker->randomElement(['pending', 'confirmed', 'completed', 'canceled']),
        ];
    }
}
