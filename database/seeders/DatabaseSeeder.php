<?php

namespace Database\Seeders;

use App\Modules\Cars\Models\Car;
use App\Modules\Users\Models\User;
use App\Modules\Bookings\Models\Booking;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Car::factory(1000)->create();
        User::factory(500)->create();
        Booking::factory(2000)->create();
    }
}
