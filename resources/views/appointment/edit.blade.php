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

                        <div class="row justify-content-end mb-3">
                            <form action="{{ route('appointment.destroy', ['appointment' => $data->appointment_id]) }}"
                                method="post" id="deleteUserForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" id="deleteUserBtn" class="align btn btn-danger">Delete Appointment
                                </button>
                            </form>
                        </div>
                        <div class="card card-warning">

                            <div class="card-header">
                                <h3 class="card-title">Update Appointment</h3>
                            </div>

                            <form action="{{ route('appointment.update', ['appointment' => $data->appointment_id]) }}"
                                method="post" id="newuserform">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control"
                                                    value="{{ $data->date }}">
                                                @error('date')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="time">Time</label>
                                                <select name="time" class="form-control" id="time_slot_select">
                                                    <option value="" selected>Select</option>
                                                    @foreach ($available_time_slots as $slot)
                                                        @php
                                                            $formattedSlot = date('H:i', strtotime($slot));
                                                        @endphp
                                                        <option value="{{ $slot }}"
                                                            {{ $data->time == $slot ? 'selected' : '' }}>
                                                            {{ $formattedSlot }}
                                                        </option>
                                                    @endforeach
                                                </select>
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
                                                <select name="type" id="type" class="form-control">

                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->treatment_id }}"
                                                            {{ $data->treatment_id == $category->treatment_id ? 'selected' : '' }}>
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
                                                    readonly value="{{ $data->price }}">
                                                @error('price')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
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

    <script>
        $(document).ready(function() {
            // When the date input changes, fetch the available time slots
            $('input[name="date"]').on('change', function() {
                var selectedDate = $(this).val();

                if (selectedDate) {
                    $.ajax({
                        url: '/appointments/available-times',
                        method: 'GET',
                        data: {
                            date: selectedDate
                        },

                        success: function(response) {
                            var timeSlotSelect = $('#time_slot_select');
                            timeSlotSelect.empty(); // Clear existing options

                            if (response.available_slots.length === 0) {
                                timeSlotSelect.append(
                                    '<option value="">No time slots available, please select another date</option>'
                                );
                            } else {
                                // Add a default "Select" option
                                timeSlotSelect.append(
                                    '<option value="" selected>Select</option>');

                                // Loop through available slots and add them as options
                                response.available_slots.forEach(function(slot) {
                                    timeSlotSelect.append('<option value="' + slot +
                                        '">' + slot + '</option>');
                                });

                                // Optionally, reselect the current slot if it matches the initial value
                                var currentSlot = "{{ $data->time }}";
                                if (response.available_slots.includes(currentSlot)) {
                                    timeSlotSelect.val(currentSlot);
                                }
                            }
                        },
                        error: function() {
                            console.error('Error fetching available time slots.');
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


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('deleteUserBtn').addEventListener('click', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once deleted, you will not be able to recover!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('deleteUserForm').submit();
                }
            });
        });
    </script>
@endsection
