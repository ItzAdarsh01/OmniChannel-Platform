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
                <h1 class="h3 mb-0 text-gray-800">IVR CSAT Report</h1>
            </div>

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    
                    <form method="GET" class="mb-3 d-flex align-items-center">
                        From
                        <input type="date" name="from_date" class="form-control mx-2" value="{{ request('from_date') }}">

                        To
                        <input type="date" name="to_date" class="form-control mx-2" value="{{ request('to_date') }}">

                        <button type="submit" class="btn btn-primary">Search</button>

                        <a href="{{ route('csatreport') }}" class="btn btn-secondary mx-2">Reset</a>

                        <!-- ✅ Excel button -->
                        <a href="{{ route('csat.export', [
                            'from_date' => request('from_date'),
                            'to_date' => request('to_date')
                        ]) }}" class="btn btn-success">
                            Excel
                        </a>
                    </form>
                </div>

                <!-- Table -->
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered" width="100%">
                            <thead>
                                <tr>
                                    <th>SR No.</th>
                                    <th>Phone</th>
                                    <th>Satisfied / Not Satisfied</th>                           
                                    <th>Status</th>
                                    <th>Call Date</th>
                                    <th>Length in sec</th>
                                    <th>Comments</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $sr = 1; @endphp

                                @forelse($data as $row)
                                    <tr>
                                        <td>{{ $sr++ }}</td>
                                        <td>{{ $row['phone_number'] ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $row['campaign_id'] == "Not_satisfied_Pebble" ? 'danger' : 'success' }}">
                                                {{ $row['campaign_id'] == "Not_satisfied_Pebble"? 'Not Satisfied' : 'Satisfied' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $row['status'] == 'TIMEOT' ? 'danger' : 'success' }}">
                                                {{ $row['status'] ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ isset($row['call_date']) 
                                                ? \Carbon\Carbon::parse($row['call_date'])->format('d-m-Y H:i:s') 
                                                : '-' 
                                            }}
                                        </td>

                                        <td>{{ $row['length_in_sec'] ?? '-' }}</td>

                                        <td>{{ $row['comments'] ?? '-' }}</td>

                                        <td>{{ $row['term_reason'] ?? '-' }}</td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">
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
                                <a href="?page={{ $current_page + 1 }}&from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" class="btn btn-primary btn-sm">Next ➡</a>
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