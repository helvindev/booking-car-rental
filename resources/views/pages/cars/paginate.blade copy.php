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