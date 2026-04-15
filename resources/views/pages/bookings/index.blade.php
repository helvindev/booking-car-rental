@extends('layouts.app')

@section('title', 'Form Booking')

@section('content')
<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            @if($car['data'])
                <div class="col-md-8">
                    <h2 class="mb-4">Booking Form for: {{ $car['data']->name }}</h2>
                    <div class="car-wrap rounded mb-4">
                        <div class="img rounded d-flex align-items-end" style="background-image: url('/images/car-11.jpg'); height: 200px;"></div>
                        <div class="text p-3">
                            <h3>{{ $car['data']->name }}</h3>
                            <p>Brand: {{ $car['data']->brand }}</p>
                            <p>Price per day: Rp {{ number_format($car['data']->price_per_day, 2) }}</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('bookings.store', $car['data']->id) }}" id="bookingForm" method="POST">
                        @csrf
                        <input type="hidden" name="car_id" id="car_id" class="form-control" value="{{ $car['data']->id }}" readonly required>
                        <input type="hidden" name="user_id" id="user_id" class="form-control" value="{{ session('user_id') }}" readonly required>
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" value="{{ session('user_name') }}" readonly required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ session('user_email') }}" readonly required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="end_date">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Submit Booking</button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            @else
                <div class="col-md-8">
                    <h2 class="mb-4 text-center">Currently the car is not available!</h2>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $.validator.addMethod("greaterThanStart", function(value, element) {
            var startDate = $('#start_date').val();
            return Date.parse(value) > Date.parse(startDate);
        }, "End date must be after start date.");

        $("#bookingForm").validate({
            rules: {
                start_date: { required: true, date: true },
                end_date: { required: true, date: true, greaterThanStart: true }
            },
            messages: {
                start_date: {
                    required: "Start date is required",
                    date: "Please enter a valid date"
                },
                end_date: {
                    required: "End date is required",
                    date: "Please enter a valid date",
                    greaterThanStart: "End date must be after start date"
                }
            },
            submitHandler: function(form) {
                form.submit(); 
            }
        });
    });
</script>
@endsection