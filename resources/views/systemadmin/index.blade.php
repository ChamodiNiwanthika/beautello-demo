@extends('layouts.app')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>System Admin Details</h1>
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
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>NIC</th>
                                            <th>Address</th>
                                            <th>Contact Number</th>
                                            <th>User Role</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($listdata as $data)
                                            <tr>

                                                <td>{{ $data->name }}</td>
                                                <td>{{ $data->email }}</td>
                                                @if ($data->user_nic == null)
                                                    <td>-</td>
                                                @else
                                                    <td>{{ $data->user_nic }}</td>
                                                @endif

                                                @if ($data->address == null)
                                                    <td>-</td>
                                                @else
                                                    <td>{{ $data->address }}</td>
                                                @endif

                                                @if ($data->contact_number == null)
                                                    <td>-</td>
                                                @else
                                                    <td>{{ $data->contact_number }}</td>
                                                @endif

                                                <td>{{ $data->user_role }}</td>

                                                @if ($data->is_active == 1)
                                                    <td><span class="badge badge-success">Active</span></td>
                                                @elseif($data->is_active == 0)
                                                    <td><span class="badge badge-danger">Inactive</span></td>
                                                @endif
                                                <td class="center-icons">
                                                    <a href="{{ route('systemadmin.edit', $data->id) }}" title="Edit">
                                                        <i class="fas fa-edit edit-icon"></i>
                                                    </a>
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
