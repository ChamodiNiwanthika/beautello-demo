@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Stock Details</h1>
                    </div>

                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row justify-content-end mb-3">
                            <form action="{{ route('out_stock.index') }}" method="GET">
                                <button type="submit" class="align btn btn-info">Out Stock History</button>
                            </form>
                        </div>
                        <div class="card card-warning">

                            <div class="card-header">
                                <h3 class="card-title">Add New Out Stock Details</h3>
                            </div>

                            <form action="{{ route('out_stock.store') }}" method="post" id="newuserform">
                                @csrf
                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Brand</label>
                                                <select name="type" id="type" class="form-control">

                                                    <option value="">Select</option>
                                                    @foreach ($brands as $item)
                                                        <option {{ old('type') == $item->brand_id ? 'selected' : '' }}
                                                            value="{{ $item->brand_id }}">{{ $item->name }}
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
                                                <label for="expired_date">Quantity</label>
                                                <input type="number" name="quantity" class="form-control" id="quantity"
                                                    value="{{ old('quantity') }}">
                                                @error('quantity')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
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
@endsection
