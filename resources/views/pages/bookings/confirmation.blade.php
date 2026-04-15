@extends('layouts.app')

@section('title', 'Booking Detail')

@section('content')
    <section class="ftco-section bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h3 class="mb-0">Booking Detail</h3>
                        </div>
                        <div class="card-body" style="color: black;">
                            <div class="alert alert-success text-center fw-bold">
                                Booking submitted successfully!
                            </div>

                            <h4 class="mb-3">Car Information</h4>
                            <ul class="list-group mb-4">
                                <li class="list-group-item"><strong>Name:</strong> {{ $booking['data']->car_name }}</li>
                                <li class="list-group-item"><strong>Brand:</strong> {{ $booking['data']->brand }}</li>
                            </ul>

                            <h4 class="mb-3">User Information</h4>
                            <ul class="list-group mb-4">
                                <li class="list-group-item"><strong>Full Name:</strong> {{ $booking['data']->user_name }}</li>
                                <li class="list-group-item"><strong>Email:</strong> {{ $booking['data']->email }}</li>
                            </ul>

                            <h4 class="mb-3">Booking Details</h4>
                            <ul class="list-group mb-4">
                                <li class="list-group-item"><strong>Id:</strong> {{ $booking['data']->id }}</li>
                                <li class="list-group-item"><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($booking['data']->start_date)->format('d M Y') }}</li>
                                <li class="list-group-item"><strong>End Date:</strong> {{ \Carbon\Carbon::parse($booking['data']->end_date)->format('d M Y') }}</li>
                                <li class="list-group-item"><strong>Total Price:</strong> <span class="text-success fw-bold">Rp {{ number_format($booking['data']->total_price, 2) }}</span></li>
                                <li class="list-group-item"><strong>Status:</strong> 
                                    @if($booking['data']->status === 'confirmed')
                                        <span class="badge bg-success text-uppercase" style="color: white !important;">{{ $booking['data']->status }}</span>
                                    @else
                                        <span class="badge bg-secondary text-uppercase" style="color: white !important;">{{ $booking['data']->status }}</span>
                                    @endif
                                </li>
                            </ul>

                            <a href="{{ route('cars.index') }}" class="btn btn-outline-primary">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
