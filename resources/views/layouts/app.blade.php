<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Booking Car Rental</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        @include('partials.style')
    </head>
    <body>
        @include('partials.navbar')
    
        <div class="hero-wrap ftco-degree-bg" style="background-image: url('{{ asset('images/bg_1.jpg') }}');" data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
                <div class="container">
                    <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
                        <div class="col-lg-8 ftco-animate">
                        <div class="text w-100 text-center mb-md-5 pb-md-5">
                            <h1 class="mb-4">Fast &amp; Easy Way To Rent A Car</h1>
                            <p style="font-size: 18px;">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @yield('content')

        @include('partials.footer')
        @include('partials.script')
        
        @yield('scripts')
    </body>
</html>