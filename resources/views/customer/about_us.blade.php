<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('assets/css/custom-styles.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Styles from stack -->
    @stack('styles')
</head>

<body>
    <section class="content-header" style="background-color: #f2f2f2;">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Welcome to Salon Beautello</h1>
                    <p>Your destination for style, beauty, and relaxation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-sm-6">

                    <div class="col-12">
                        <img src="{{ asset('assets/imgs/home1.jpg') }}" alt="Salon Beautello" class="product-image">
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <h2>About Us</h2>
                    <p>
                        Salon Beautello is the premier destination for beauty and wellness in Sri Lanka. Our
                        highly
                        skilled
                        professionals are dedicated to providing exceptional services in hairstyles, manicures,
                        pedicures,
                        makeup application, and face and body treatments.
                    </p>

                    <h2>Our Services</h2>
                    <p>
                        With a commitment to excellence and a focus on personalized experiences, we offer a warm
                        and
                        inviting
                        atmosphere where you can indulge in a transformative journey of self-care. Step into our
                        salon and
                        discover the artistry, precision, and expertise that will enhance your natural beauty
                        and
                        leave you
                        feeling refreshed, rejuvenated, and confident.
                    </p>

                    <h2>Meet Our Team</h2>
                    <p>
                        Our team is composed of highly skilled professionals who are passionate about what they
                        do.
                        They are
                        here to ensure that every customer receives the best possible experience.
                    </p>
                </div>
            </div>
        </div>
        <div class="col text-right mb-3">
            <a href="{{ url()->previous() }}" class="btn btn-dark btn-lg">Back</a>
        </div>
    </section>

    @include('layouts.guest_footer')
</body>

</html>
