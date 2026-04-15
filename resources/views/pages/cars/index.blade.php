@extends('layouts.app')

@section('title', 'Booking Car Rental')

@section('content')
<section class="ftco-section bg-light">
    <div class="container">
        <form id="filterForm" method="GET" action="{{ url()->current() }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-5">
                    <select name="brand" id="brand" class="form-control">
                        <option value="">-- Select Brand --</option>
                        <option value="Toyota" {{ request('brand') == 'Toyota' ? 'selected' : '' }}>Toyota</option>
                        <option value="Honda" {{ request('brand') == 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Ford" {{ request('brand') == 'Ford' ? 'selected' : '' }}>Ford</option>
                        <option value="BMW" {{ request('brand') == 'BMW' ? 'selected' : '' }}>BMW</option>
                        <option value="Daihatsu" {{ request('brand') == 'Daihatsu' ? 'selected' : '' }}>Daihatsu</option>
                        <option value="Porsche" {{ request('brand') == 'Porsche' ? 'selected' : '' }}>Porsche</option>
                        <option value="Hyundai" {{ request('brand') == 'Hyundai' ? 'selected' : '' }}>Hyundai</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <select name="price_range" id="price_range" class="form-control">
                        <option value="">-- Select Price Range --</option>
                        <option value="0-500000" {{ request('price_range') == '0-500000' ? 'selected' : '' }}>Rp 0 - Rp 500,000</option>
                        <option value="500001-1000000" {{ request('price_range') == '500001-1000000' ? 'selected' : '' }}>Rp 500,001 - Rp 1,000,000</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100" style="padding-top: 13px; padding-bottom: 13px;">Filter</button>
                </div>
            </div>
        </form>

        <div id="car-pagination-wrapper">
            <div class="row" id="car-list">
                @forelse($cars['data'] ?? [] as $car)
                    <div class="col-md-4">
                        <div class="car-wrap rounded ftco-animate">
                            <div class="img rounded d-flex align-items-end" style="background-image: url(images/car-11.jpg);"></div>
                            <div class="text">
                                <h2 class="mb-0"><a href="car-single.html">{{ $car->name }}</a></h2>
                                <div class="d-flex mb-3">
                                    <span class="cat">{{ $car->brand }}</span>
                                    <p class="price ml-auto">Rp {{ number_format($car->price_per_day, 2) }}<span>/day</span></p>
                                </div>
                                <p class="d-flex mb-0 d-block">
                                    @auth
                                    <a href="{{ route('bookings.detail', $car->id) }}" class="btn btn-primary py-2 mr-1">Book now</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary py-2 mr-1">Book now</a>
                                    @endauth
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <h2 class="text-center">No cars available!</h2>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="row mt-5 pagination">
            <div class="col text-center">
                @if($cars['data'])
                    <div class="block-27">
                        <ul>
                            @if ($cars['current_page'] > 1)
                                <li><a href="?page={{ $cars['current_page'] - 1 }}">&lt;</a></li>
                            @endif

                            @for ($i = 1; $i <= $cars['last_page']; $i++)
                                <li>
                                    <a class="{{ $i == $cars['current_page'] ? 'active' : '' }}" href="?page={{ $i }}">{{ $i }}</a>
                                </li>
                            @endfor

                            @if ($cars['current_page'] < $cars['last_page'])
                                <li><a href="?page={{ $cars['current_page'] + 1 }}">&gt;</a></li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection


@section('scripts')
    <script>
        let xhrRequest;
        let noCache = new Date().getTime();

        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            let page = $(this).attr('href').split('page=')[1];
            fetchData(page);
        });

        function fetchData(page) {
            if (xhrRequest) xhrRequest.abort();
            $('#car-pagination-wrapper').html('<p class="text-center">Loading...</p>');

            let queryString = $('#filterForm').serialize();

            xhrRequest = $.ajax({
                url: "?page=" + page + "&" + queryString + "&_=" + noCache,
                type: "GET",
                cache: false,
                success: function (data) {
                    $('#car-pagination-wrapper').html(data);
                },
                error: function (xhr) {
                    if (xhr.statusText !== "abort") {
                        console.log(xhr.responseText);
                        alert('Gagal memuat data.');
                    }
                }
            });
        }

    </script>
@endsection