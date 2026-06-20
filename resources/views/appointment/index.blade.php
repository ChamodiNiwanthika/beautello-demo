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
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <table id="example2" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Appointment No</th>
                                            @if (auth()->user()->user_role_id != 3)
                                                <th>Name</th>
                                            @endif
                                            <th>Time</th>
                                            <th>Treatmenet</th>
                                            <th>Price</th>
                                            @if (auth()->user()->user_role_id == 3)
                                                <th>Action</th>
                                            @endif
                                            @if (auth()->user()->user_role_id == 1)
                                                <th>Action</th>
                                            @endif
                                            @if (auth()->user()->user_role_id == 2)
                                                <th>Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($listdata as $data)
                                            <tr>
                                                <td>{{ $data->date }}</td>
                                                <td>{{ $data->appointment_no }}</td>
                                                @if (auth()->user()->user_role_id != 3)
                                                    <td>{{ $data->name }}</td>
                                                @endif
                                                <td>{{ \Carbon\Carbon::parse($data->time)->format('H:i') }}</td>
                                                <td>{{ $data->title }}</td>
                                                <td>{{ $data->price }}</td>

                                                @if (auth()->user()->user_role_id == 3)
                                                    <td>
                                                        @if ($data->status == 0)
                                                            <a href="{{ route('appointment.edit', $data->appointment_id) }}"
                                                                title="Edit">
                                                                <i class="fas fa-edit edit-icon"></i>
                                                            </a>
                                                        @elseif($data->status == 1 || $data->status == 7)
                                                            <span class="badge badge-success">Approved</span>
                                                        @elseif($data->status == 2)
                                                            <span class="badge badge-danger">Reject</span>
                                                        @elseif($data->status == 6)
                                                            <a href="{{ route('feedback.create', ['appointment_id' => $data->appointment_id]) }}"
                                                                title="Submit Feedback" class="btn btn-primary btn-sm">Your
                                                                Feedback</a>
                                                        @elseif($data->status == 4)
                                                            <span class="badge badge-info">Feedback sent</span>
                                                        @elseif($data->status == 3)
                                                            <span class="badge badge-success">Done</span>
                                                        @elseif($data->status == 8)
                                                            <span class="badge badge-danger">No Show</span>
                                                        @endif

                                                    </td>
                                                @endif

                                                @if (auth()->user()->user_role_id == 1)
                                                    <td>
                                                        @if ($data->status == 0)
                                                            <a href="{{ route('appoinment_approve.edit', $data->appointment_id) }}"
                                                                title="appoinment approve"
                                                                class="btn btn-primary btn-sm">Approve Appoinment
                                                            </a>
                                                        @elseif($data->status == 1)
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <a href="{{ route('admin_appointment.edit', $data->appointment_id) }}"
                                                                        title="Edit" class="btn btn-warning btn-sm">Assign
                                                                        Staff</a>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <form
                                                                        action="{{ route('appointments.no-show', ['id' => $data->appointment_id]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <button class="btn btn-danger btn-sm"
                                                                            type="submit">No Show</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @elseif($data->status == 2)
                                                            <span class="badge badge-danger">Reject</span>
                                                        @elseif($data->status == 3)
                                                            <a href="{{ route('payment.create', ['appointment_id' => $data->appointment_id]) }}"
                                                                title="Payment" class="btn btn-primary btn-sm">Payment
                                                            </a>
                                                        @elseif($data->status == 6 || $data->status == 4)
                                                            <span class="badge badge-success">Payment Done</span>
                                                        @elseif($data->status == 7)
                                                            <span class="badge badge-info">Assign</span>
                                                        @elseif($data->status == 8)
                                                            <span class="badge badge-danger">No Show</span>
                                                        @endif
                                                    </td>
                                                @endif


                                                @if (auth()->user()->user_role_id == 2)
                                                    <td>
                                                        @if ($data->status == 7)
                                                            <form
                                                                action="{{ route('appointments.done', ['id' => $data->appointment_id]) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <button class="btn btn-success btn-sm"
                                                                    type="submit">Done</button>
                                                            </form>
                                                        @elseif($data->status == 3)
                                                            <span class="badge badge-success">Done</span>
                                                        @elseif($data->status == 4 || $data->status == 6)
                                                            <span class="badge badge-success">Done</span>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

    <script>
        $(function() {
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "order": [
                    [0, 'desc']
                ]
            });
        });
    </script>
@endsection
