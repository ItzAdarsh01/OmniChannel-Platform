@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }
</style>

@section('dynamic_page')

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Email </h1>
            </div>

            <!-- Table Card -->
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Email</h6>
                </div>

                {{-- Filters --}}
                <div class="card-body border mb-3">
                    <div id="overlaysExcel">
                        <div class="cv-spinner"><span class="spinner"></span></div>
                    </div>

                    <form id="formSubmit" method="GET" action="{{ route('emailmessage') }}" class="row align-items-end">

                        <div class="col-md-2 mb-3">
                            <label for="from_date"><strong>From Date</strong></label>
                            <div class="icon-inside position-relative">
                                <input type="text" name="from_date" class="form-control flatpickr" id="from_date"
                                    value="{{ request()->get('from_date') ?? '' }}"
                                    placeholder="Select Date">

                                <i class="fa fa-calendar position-absolute" aria-hidden="true"
                                    style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"
                                    onclick="document.getElementById('from_date').focus();"></i>
                            </div>
                        </div>

                        <div class="col-md-2 mb-3 position-relative">
                            <label for="to_date"><strong>To Date</strong></label>
                            <input type="text" name="to_date" class="form-control flatpickr" id="to_date"
                                value="{{ request()->get('to_date') ?? '' }}"
                                placeholder="Select Date">

                            <i class="fa fa-calendar position-absolute" aria-hidden="true"
                                style="right: 19px; top: 72%; transform: translateY(-50%); cursor: pointer;"
                                onclick="document.getElementById('to_date').focus();"></i>
                        </div>

                        <div class="col-md-3 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Go
                            </button>

                            <button type="button" class="btn btn-danger" onclick="resetFilters()">
                                <i class="fa fa-window-restore"></i> Reset
                            </button>
                        </div>

                    </form>
                </div>

                {{-- Table --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Message</th>
                                    <th>Message Sent Type</th>
                                    <th>Send To</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                    <th>Send Reply</th>
                                    <th>Time</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($emailsmslogs as $log)
                                    <tr>
                                        {{--  Message --}}
                                        <td style="max-width: 350px;">
                                            @if(($log->channel ?? '') === 'email')
                                                <b>{{ $log->subject ?? '(No Subject)' }}</b><br>
                                                {{ \Illuminate\Support\Str::limit(strip_tags($log->body_text ?? $log->body_html ?? ''), 120) }}
                                            @else
                                                {{ \Illuminate\Support\Str::limit(strip_tags($log->body_text ?? ''), 140) }}
                                            @endif
                                        </td>

                                        {{--  Message Sent Type --}}
                                        <td>{{ $log->direction ?? 'inbound' }}</td>

                                        {{--  Send To --}}
                                        <td>
                                            <b>From:</b> {{ $log->from_identity ?? 'N/A' }} <br>
                                            <b>To:</b> {{ $log->to_identity ?? 'N/A' }}
                                        </td>

                                        {{--  Mode --}}
                                        <td>{{ strtoupper($log->channel ?? 'N/A') }}</td>

                                        {{--  Status --}}
                                        <td>{{ $log->ticket_status ?? 'N/A' }}</td>

                                        <td>
                                            @if($log->is_replied == 1)
                                                <button class="btn btn-success btn-sm" disabled>
                                                    Replied
                                                </button>
                                            @else
                                                <button class="btn btn-primary btn-sm replyBtn" 
                                                    data-id="{{ $log->id }}">
                                                    Reply
                                                </button>
                                            @endif
                                        </td>

                                        {{--  Time --}}
                                        <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">
                                            No records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                        {{--  Pagination --}}
                        {{ $emailsmslogs->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

<script>
    function resetFilters() {
        window.location.href = "{{ route('emailmessage') }}";
    }
    $('#overlaysExcel').hide();

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Sabhi reply buttons pakdo
    const replyButtons = document.querySelectorAll('.replyBtn');

    replyButtons.forEach(button => {
        button.addEventListener('click', function () {

            let id = this.getAttribute('data-id');

            // Redirect to reply page
            window.location.href = "/email/reply/" + id;

        });
    });

});
</script>

@endsection
