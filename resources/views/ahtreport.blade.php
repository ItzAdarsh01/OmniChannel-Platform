@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }
</style>

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')

        <div class="container-fluid">

            <!-- Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                {{-- <h1 class="h3 mb-0 text-gray-800">AHT Report</h1> --}}
                <form method="GET" class="mb-3 d-flex align-items-center">
                    From
                    <input type="date" name="from_date" class="form-control mx-2" value="{{ request('from_date') }}">

                    To
                    <input type="date" name="to_date" class="form-control mx-2" value="{{ request('to_date') }}">

                    <button type="submit" class="btn btn-primary">Search</button>

                    <a href="{{ route('ahtreport') }}" class="btn btn-secondary mx-2">Reset</a>

                    <!-- ✅ Excel -->
                    <a href="{{ route('aht.export', [
                        'from_date' => request('from_date'),
                        'to_date' => request('to_date')
                    ]) }}" class="btn btn-success">
                        Excel
                    </a>
                </form>
            </div>

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">AHT Data</h6>
                </div>

                <!-- Table -->
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered" width="100%">
                            <thead>
                                <tr>
                                    <th>SR No.</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Calls</th>
                                    <th>Total Time</th>
                                    <th>Talk Time</th>
                                    <th>Wait Time</th>
                                    <th>Dispo Time</th>
                                    <th>Pause Time</th>
                                    <th>Dead Time</th>
                                    <th>AHT</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $sr = 1; @endphp

                                @forelse($data as $row)
                                    <tr>
                                        <td>{{ $sr++ }}</td>

                                        <td>{{ $row['user'] ?? '-' }}</td>
                                        <td>{{ $row['name'] ?? '-' }}</td>
                                        <td>{{ $row['calls'] ?? 0 }}</td>

                                        <td>{{ $row['total_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['talk_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['wait_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['dispo_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['pause_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['dead_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['aht'] ?? '00:00:00' }}</td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-danger">
                                            No records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between">
                            @if($current_page > 1)
                                <a href="?page={{ $current_page - 1 }}&from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" class="btn btn-primary btn-sm">⬅ Prev</a>
                            @endif

                            <span>Page {{ $current_page }}</span>

                            @if($current_page < $total_pages)
                                <a href="?page={{ $current_page + 1 }}&from_date={{ request('from_date') }}&to_date={{ request('to_date')" class="btn btn-primary btn-sm">Next ➡</a>
                            @endif
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    @include('layouts.footer')

</div>

@endsection