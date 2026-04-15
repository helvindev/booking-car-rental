<?php

namespace App\Modules\Cars\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\CarFactory;

class Car extends Model
{
    use HasFactory;

    protected $table = 'mst_cars';

    protected $fillable = [
        'name',
        'brand',
        'price_per_day',
        'availability_status',
    ];

    protected static function newFactory()
    {
        return CarFactory::new();
    }
}
