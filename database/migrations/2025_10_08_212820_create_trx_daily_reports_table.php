<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trx_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();  
            $table->integer('total_bookings');
            $table->string('booking_status');
            $table->decimal('total_revenue', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trx_daily_reports');
    }
};
