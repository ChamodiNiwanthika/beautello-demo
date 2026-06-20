@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Customers</span>
                                <span class="info-box-number">
                                    {{ $customerCount }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-female"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Staff</span>
                                <span class="info-box-number">
                                    {{ $staffCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-atom"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">System Admin</span>
                                <span class="info-box-number">
                                    {{ $adminCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-secondary elevation-1"><i class="fab fa-alipay"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pending Appointment</span>
                                <span class="info-box-number">
                                    {{ $appointmentCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-air-freshener"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Brands</span>
                                <span class="info-box-number">
                                    {{ $brandCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-dark elevation-1"><i class="fas fa-atlas"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Services</span>
                                <span class="info-box-number">
                                    {{ $servicesCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success elevation-1"><i class="fab fa-amazon-pay"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monthly Income</span>
                                <span class="info-box-number">
                                    {{ $monthlyIncomeCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-envelope"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Unread Chat</span>
                                <span class="info-box-number">
                                    {{ $chatCount }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
