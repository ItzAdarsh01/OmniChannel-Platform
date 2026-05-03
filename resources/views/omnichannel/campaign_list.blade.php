@extends('main')

@section('dynamic_page')

<div class="container-fluid">
    @include('layouts.topbar')

    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Campaign List</h6>
        </div>

        <div class="card-body">

            {{-- Error --}}
            @if(!empty($error))
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Campaign ID</th>
                            <th>Campaign Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $index => $row)
                            <tr>
                                <td>{{ ($current_page - 1) * 10 + $loop->iteration }}</td>

                                <td>{{ $row['campaign_id'] }}</td>

                                <td>{{ $row['campaign_name'] }}</td>

                                <td>
                                    <span class="badge badge-{{ $row['active'] == 'Y' ? 'success' : 'danger' }}">
                                        {{ $row['active'] == 'Y' ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-danger">
                                    No campaigns found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div>
                    Page <b>{{ $current_page }}</b> of <b>{{ $total_pages }}</b>
                </div>

                <div>

                    {{-- Prev --}}
                    @if($current_page > 1)
                        <a href="?page={{ $current_page - 1 }}" class="btn btn-sm btn-primary">
                            ← Prev
                        </a>
                    @endif

                    {{-- Pages --}}
                    @for($i = 1; $i <= $total_pages; $i++)
                        <a href="?page={{ $i }}"
                           class="btn btn-sm {{ $i == $current_page ? 'btn-dark' : 'btn-light' }}">
                            {{ $i }}
                        </a>
                    @endfor

                    {{-- Next --}}
                    @if($current_page < $total_pages)
                        <a href="?page={{ $current_page + 1 }}" class="btn btn-sm btn-primary">
                            Next →
                        </a>
                    @endif

                </div>

            </div>

        </div>
    </div>

</div>

@endsection