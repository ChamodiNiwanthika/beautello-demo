@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Appointment Details</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">


                        <div class="card card-warning">

                            <div class="card-header">
                                <h3 class="card-title">Update Appointment</h3>
                            </div>

                            <form
                                action="{{ route('admin_appointment.update', ['admin_appointment' => $data->appointment_id]) }}"
                                method="post" id="newuserform">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" id="date"
                                                    disabled value="{{ $data->date }}">
                                                @error('date')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="time">Time</label>
                                                <input type="time" name="time" class="form-control" id="time"
                                                    disabled value="{{ $formattedTime }}">
                                                @error('time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>



                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="type">Treatment</label>
                                                <select name="type" id="type" class="form-control" disabled>

                                                    @foreach ($treats as $treat)
                                                        <option value="{{ $treat->treatment_id }}"
                                                            {{ $data->treatment_id == $treat->treatment_id ? 'selected' : '' }}>
                                                            {{ $treat->title }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                                @error('type')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="price">Price</label>
                                                <input type="text" name="price" class="form-control" id="price"
                                                    disabled value="{{ $data->price }}">
                                                @error('price')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label" for="staff">Assign Staff</label>
                                                <select name="staff" id="staff" class="form-control">
                                                    <option value="">Select</option>
                                                    @foreach ($staff as $item)
                                                        <option {{ old('name') == $item->id ? 'selected' : '' }}
                                                            value="{{ $item->id }}">
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('staff')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-dark">Update</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#type').change(function() {
                var categoryId = $(this).val();
                $.ajax({
                    url: '/getPrice',
                    type: 'GET',
                    data: {
                        treatment_category_id: categoryId
                    },
                    success: function(response) {
                        $('#price').val(response.price);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
