@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Payment Details</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-warning">

                            <form action="{{ route('payment.store') }}" method="post" id="newuserform">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" id="date"
                                                    value="{{ $data->date }}" disabled>
                                                <input type="hidden" name="date" value="{{ $data->date }}">
                                                @error('date')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="time">Time</label>
                                                <input type="time" name="time" class="form-control" id="time"
                                                    value="{{ $formattedTime }}" disabled>
                                                <input type="hidden" name="time" value="{{ $formattedTime }}">
                                                @error('time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="type">Treatment Category</label>
                                                <select name="type" id="type" class="form-control" disabled>

                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->treatment_id }}"
                                                            {{ $data->treatment_id == $category->treatment_id ? 'selected' : '' }}>
                                                            {{ $category->title }}
                                                        </option>
                                                    @endforeach

                                                </select>

                                                <input type="hidden" name="treatment_id"
                                                    value="{{ $data->treatment_id }}">
                                                @error('type')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="price">Price</label>
                                                <input type="text" name="price" class="form-control"
                                                    value="{{ $data->price }}" disabled>
                                                <input type="hidden" name="price" value="{{ $data->price }}">
                                                @error('price')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="payment_type">Payment Type</label>
                                                <select name="payment_type" id="payment_type" class="form-control">
                                                    <option selected>Select</option>
                                                    <option value="1">Cash Payment</option>
                                                    <option value="2">Card Payment</option>
                                                </select>

                                                @error('payment_type')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="appointment_id" value="{{ $data->appointment_id }}">
                                <input type="hidden" name="user_id" value="{{ $data->user_id }}">
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-dark">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
