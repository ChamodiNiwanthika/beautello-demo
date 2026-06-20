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
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <table id="example2" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            @if (auth()->user()->user_role_id != 3)
                                                <th>Name</th>
                                            @endif
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Treatmenet</th>
                                            <th>Price</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($listdata as $data)
                                            <tr>
                                                @if (auth()->user()->user_role_id != 3)
                                                    <td>{{ $data->name }}</td>
                                                @endif
                                                <td>{{ $data->appointment_date }}</td>
                                                <td>{{ \Carbon\Carbon::parse($data->appointment_time)->format('H:i') }}</td>
                                                <td>{{ $data->treatment_title }}</td>
                                                <td>{{ $data->price }}</td>
                                                <td>
                                                    @if ($data->status == 1)
                                                        <a href="{{ route('payment.show', ['payment_id' => $data->payment_id]) }}"
                                                            title="invoice" class="btn btn-primary btn-sm">invoice
                                                        </a>
                                                    @endif
                                                </td>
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
            });
        });
    </script>
@endsection
