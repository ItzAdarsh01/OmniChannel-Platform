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
            <div class="d-flex justify-content-between mb-3">

            <form method="GET" class="d-flex align-items-center">
                From
                <input type="date" name="from_date" class="form-control mx-2" value="{{ request('from_date') }}">

                To
                <input type="date" name="to_date" class="form-control mx-2" value="{{ request('to_date') }}">

                <button type="submit" class="btn btn-primary">Search</button>

                <a href="{{ route('callsansweredabandonedreport') }}" class="btn btn-secondary mx-2">Reset</a>
                <a href="{{ route('caar.export', [
                'from_date' => request('from_date'),
                'to_date' => request('to_date')
            ]) }}" class="btn btn-success">
                Export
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
                                    <th>Date</th>
                                    <th>Offered Calls</th>
                                    <th>Answered Calls</th>
                                    <th>Agents Answered</th>
                                    <th>Abandoned Calls</th>
                                    <th>Abandon %</th>
                                    <th>Avg Answer Speed</th>
                                    <th>Avg Talk Time</th>
                                    <th>Total Talk Time</th>
                                    <th>Total Call Time</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $sr = 1; @endphp

                                @forelse($data as $row)
                                    <tr>
                                        <td>{{ $sr++ }}</td>

                                        <!-- Date format change -->
                                        <td>
                                            {{ isset($row['date']) ? \Carbon\Carbon::parse($row['date'])->format('d/m/Y') : '-' }}
                                        </td>

                                        <td>{{ $row['offered_calls'] ?? 0 }}</td>
                                        <td>{{ $row['answered_calls'] ?? 0 }}</td>
                                        <td>{{ $row['agents_answered'] ?? 0 }}</td>
                                        <td>{{ $row['abandoned_calls'] ?? 0 }}</td>

                                        <td>{{ $row['abandon_percentage'] ?? 0 }}%</td>
                                        <td>{{ $row['avg_answer_speed'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['avg_talk_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['total_talk_time'] ?? '00:00:00' }}</td>
                                        <td>{{ $row['total_call_time'] ?? '00:00:00' }}</td>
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