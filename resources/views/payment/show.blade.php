@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Invoice</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card-tools mb-3" style="display: flex; justify-content: flex-end;">
                            <a href="#" class="btn btn-sm btn-tool" id="download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>

                        <div class="card">

                            <div class="card-header border-0" style="background-color:rgb(211, 208, 193)">

                                <div class="d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('assets/imgs/logo.png') }}" class="brand-image"
                                        style="opacity: .8; width: 130px; height: 150px;">

                                    <p class="text-right ml-3 mb-0">
                                        65B Gregory's Road, R.G. Senanayake Mawatha, Colombo, Sri Lanka, 00700
                                    </p>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Invoice No</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted"># {{ $data->invoice_no }}</span>
                                    </p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Name</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">{{ $data->user_name }}</span>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Treatment Date</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">{{ $data->appointment_date }}</span>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Treatment Type</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">{{ $data->treatment_title }}</span>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Stylist Name</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">{{ $data->staff_name }}</span>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Treatment Time</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">{{ $formattedTime }}</span>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-bottom mb-3">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Payment Type</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">
                                            @if ($data->payment_type == 1)
                                                Cash Payment
                                            @elseif($data->payment_type == 2)
                                                Card Payment
                                            @endif
                                        </span>
                                    </p>
                                </div>


                                <div class="d-flex justify-content-between align-items-center mb-0">
                                    <p class="d-flex flex-column text-left">
                                        <span class="text-muted">Total Price</span>
                                    </p>
                                    <p class="d-flex flex-column text-right">
                                        <span class="text-muted">Rs {{ $data->price }}/=</span>
                                    </p>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center mb-0">
                                    <p class="d-flex flex-column">
                                        <span class="text-muted  font-weight-bold"> Note: please inform us of any
                                            allergies
                                            or medical
                                            conditions.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById('download').addEventListener('click', function() {
            const element = document.querySelector('.card');

            html2pdf()
                .from(element)
                .save('inventry.pdf');
        });
    </script>
@endsection
