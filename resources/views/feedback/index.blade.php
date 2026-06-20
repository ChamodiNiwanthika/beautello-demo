@extends('layouts.app')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Ratings & Reviews</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mt-2">
                                @forelse ($feedbacks as $feedback)
                                    <p class="card-text">{{ $feedback->title }}</p>
                                    <h5 class="card-title">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $feedback->rating)
                                                &#9733;
                                            @else
                                                &#9734;
                                            @endif
                                        @endfor
                                    </h5>
                                    <p class="card-text">{{ $feedback->comment ? $feedback->comment : '' }}</p>
                                    <hr>
                                @empty
                                    <div style="display: flex; text-align: center; align-items: center;">
                                        <p>Ratings & Reviews not found</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>


                    <!-- Manual Pagination -->
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-center">
                            <li class="page-item {{ $feedbacks->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $feedbacks->previousPageUrl() }}">Previous</a>
                            </li>

                            @php
                                $startPage = max($feedbacks->currentPage() - 2, 1);
                                $endPage = min($startPage + 4, $feedbacks->lastPage());
                            @endphp

                            @for ($i = $startPage; $i <= $endPage; $i++)
                                <li class="page-item {{ $feedbacks->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $feedbacks->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <li class="page-item {{ !$feedbacks->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $feedbacks->nextPageUrl() }}">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>

            </div>
        </section>
    </div>
@endsection
