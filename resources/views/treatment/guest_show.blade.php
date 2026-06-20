<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Stylesheets -->
    <link href="{{ asset('assets/css/custom-styles.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Additional styles -->
    @stack('styles')

    <!-- Page title -->
    <title>Welcome to Salon Beautello</title>
</head>

<body>

    <section class="content-header" style="background-color: #f2f2f2;">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Welcome to Salon Beautello</h1>
                    <p>Your destination for style, beauty, and relaxation.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <nav>
                        <a href="{{ route('home') }}" class="btn btn-warning">Home</a>
                        <a href="{{ route('register') }}" class="btn btn-info">Register</a>
                        <a href="{{ route('login') }}" class="btn btn-success">Login</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <div class="container">
        <section class="content">
            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="form-group">
                            <form action="{{ route('guest_treatment_view.index') }}" method="GET">
                                <div class="input-group mb-3">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search Treatments">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit">Search</button>
                                        <form action="{{ route('guest_treatment_view.index') }}" method="GET">
                                            <button class="btn btn-danger" type="submit">Reset</button>
                                        </form>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="card card-solid">
                <div class="card-body pb-0">
                    <div class="row">
                        @forelse ($listdata as $product)
                            <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                <div class="card bg-light d-flex flex-fill">
                                    <div class="card-body pt-3">

                                        <div style="text-align:right">
                                            <h6>
                                                <span class="badge badge-info"><b>{{ $product->type }}</b></span>
                                            </h6>
                                        </div>
                                        <div class="col-7">
                                            <h2 class="lead" title="{{ $product->title }}">
                                                <b>{{ \Illuminate\Support\Str::limit($product->title, 12) }}</b>
                                            </h2>
                                        </div>

                                        <div class="col-12">
                                            <a target="_blank" href="{{ URL::asset('storage/' . $product->image) }}">
                                                <img class="shadow-1-strong rounded img-fluid" style="height: 250px;"
                                                    src="{{ URL::asset('storage/' . $product->image) }}">
                                            </a>
                                        </div>

                                        <div class="col-7 mt-3">
                                            <h6>
                                                <i class="nav-icon icon fas fa-hand-holding-usd"></i>

                                                <b>LKR {{ $product->price }}/=</b>
                                            </h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="display: flex; text-align: center; align-items: center;">
                                <p>Treatments not found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card card-solid">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Ratings & Reviews</h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mt-2">
                            @forelse ($feedbacks as $feedback)
                                <p class="card-text">{{ $feedback->title }}</p>
                                <h5 class="card-title">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $feedback->rating)
                                            &#9733;
                                        @else
                                            &#9734;
                                        @endif
                                    @endfor
                                </h5>
                                <p class="card-text">{{ $feedback->comment ? $feedback->comment : '' }}</p>
                                <hr>
                            @empty
                                <div style="display: flex; text-align: center; align-items: center;">
                                    <p>Ratings & Reviews not found</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                        <li class="page-item {{ $feedbacks->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $feedbacks->previousPageUrl() }}">Previous</a>
                        </li>

                        @php
                            $startPage = max($feedbacks->currentPage() - 2, 1);
                            $endPage = min($startPage + 4, $feedbacks->lastPage());
                        @endphp

                        @for ($i = $startPage; $i <= $endPage; $i++)
                            <li class="page-item {{ $feedbacks->currentPage() == $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $feedbacks->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor

                        <li class="page-item {{ !$feedbacks->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $feedbacks->nextPageUrl() }}">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </div>
    @include('layouts.guest_footer')

</body>

</html>
