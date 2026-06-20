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
                                <h3 class="card-title">Add Appointment</h3>
                            </div>

                            <form action="{{ route('appointment.store') }}" method="post" id="newuserform">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" id="date"
                                                    value="{{ old('date') }}">
                                                @error('date')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="time">Time</label>
                                                <select name="time" class="form-control" id="time">
                                                    <option value="">Select</option>
                                                </select>
                                                @error('time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    @if ($treatment_id == null)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Treatment Category</label>
                                                    <select name="type" id="type" class="form-control">
                                                        <option value="">Select</option>
                                                        @foreach ($categories as $category)
                                                            <option
                                                                {{ old('type') == $category->treatment_id ? 'selected' : '' }}
                                                                value="{{ $category->treatment_id }}">
                                                                {{ $category->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('type')
                                                        <small class="text-danger"> {{ $message }} </small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="price">Price</label>
                                                    <input type="text" name="price" class="form-control" id="price"
                                                        readonly>
                                                    @error('price')
                                                        <small class="text-danger"> {{ $message }} </small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Treatment Category</label>
                                                    <select name="type" id="type" class="form-control">
                                                        <option value="">Select</option>
                                                        @foreach ($categories as $category)
                                                            <option
                                                                {{ old('type') == $category->treatment_id || ($treatment && $treatment->treatment_id == $category->treatment_id) ? 'selected' : '' }}
                                                                value="{{ $category->treatment_id }}">
                                                                {{ $category->title }}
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
                                                        value="{{ $treatment ? $treatment->price : '' }}"
                                                        {{ $treatment_id ? 'readonly' : '' }}>
                                                    @error('price')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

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

    <script>
        // JavaScript for fetching available time slots
        $(document).ready(function() {
            $('#date').on('change', function() {
                const selectedDate = $(this).val();

                if (selectedDate) {
                    $.ajax({
                        url: '/appointments/available-times', // Ensure this is the correct endpoint
                        method: 'GET',
                        data: {
                            date: selectedDate
                        }, // Ensure the correct data is sent
                        success: function(response) {
                            const availableSlots = response.available_slots;
                            const timeSelect = $('#time');

                            // Clear existing options
                            timeSelect.empty();

                            if (availableSlots && availableSlots.length > 0) {
                                // If there are available slots, add them as options
                                timeSelect.append('<option value="">Select</option>');
                                availableSlots.forEach(function(slot) {
                                    timeSelect.append(
                                        `<option value="${slot}">${slot}</option>`
                                    );
                                });
                            } else {
                                // If no available slots, display a "no slots" option
                                timeSelect.append(
                                    '<option value="">No time slots available, please select another date</option>'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching available time slots:', error);
                        }
                    });
                }
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#type').change(function() {
                var categoryId = $(this).val();
                $.ajax({
                    url: '/getPrice',
                    type: 'GET',
                    data: {
                        treatment_id: categoryId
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
