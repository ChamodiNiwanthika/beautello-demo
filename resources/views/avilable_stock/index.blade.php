@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Avilable Stock Details</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card card-solid">
                <div class="card-body pb-0">
                    <div class="row">

                        @forelse ($currentStats as $brand)
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="info-box">
                                    <div>
                                        <img src="{{ asset('storage/' . $brand['image']) }}" alt="Brand Image"
                                            style="max-width: 100px; height: 60px;">
                                    </div>
                                    <div class="info-box-content">
                                        <span class="info-box-text" title="{{ $brand['name'] }}">
                                            {{ $brand['name'] }}</span>
                                        <span class="info-box-number">
                                            Quantity: {{ $brand['quantity'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="display: flex; text-align: center; align-items: center;">
                                <p>No Avilable Stock</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
