@extends('layouts.app')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Brands we used</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card card-solid">
                <div class="card-body pb-0">
                    <div class="row">
                        @forelse ($listdata as $product)
                            <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                <div class="card bg-light d-flex flex-fill">
                                    <div class="card-body pt-3">


                                        <div class="col-7">
                                            <h2 class="lead" title="{{ $product->name }}">
                                                <b>{{ \Illuminate\Support\Str::limit($product->name, 12) }}</b>
                                            </h2>
                                        </div>

                                        <div class="col-12">
                                            <a target="_blank" href="{{ URL::asset('storage/' . $product->image) }}">
                                                <img class="shadow-1-strong rounded img-fluid" style="height: 250px;"
                                                    src="{{ URL::asset('storage/' . $product->image) }}">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="display: flex; text-align: center; align-items: center;">
                                <p>Brands not found</p>
                            </div>
                        @endforelse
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
