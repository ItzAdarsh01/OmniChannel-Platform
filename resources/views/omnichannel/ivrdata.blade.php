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
                <h1 class="h3 mb-0 text-gray-800">IVR Data </h1>
            </div>

            <!-- Table Card -->
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">IVR Data</h6>
                </div>

                {{-- Filters --}}
                <div class="card-body border mb-3">
                    <div id="overlaysExcel">
                        <div class="cv-spinner"><span class="spinner"></span></div>
                    </div>

                    <form id="formSubmit" method="GET" action="{{ route('ivrdata') }}" class="row align-items-end">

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
                                    <th>SR No.</th>
                                    <th>Ticket No.</th>
                                    <th>Mobile No.</th>
                                    <th>Selected IVR Menu</th>
                                    <th>Selected Services</th>
                                    <th>Language</th>
                                    <th>Call Date & Time</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php 
                                    $sr = ($ivrdata->currentPage() - 1) * $ivrdata->perPage() + 1; 
                                @endphp
                                @forelse($ivrdata as $row)
                                <tr>
                                    <td>{{ $sr++ }}</td>

                                    <td>{{ $row['ticket_no'] ?? 'N/A' }}</td>

                                    <td>{{ $row['phone_number'] ?? 'N/A' }}</td>

                                    <td>{{ $row['category'] ?? 'N/A' }}</td>

                                    <td>{{ $row['service_name'] ?? 'N/A' }}</td>

                                    <td>{{ $row['language'] ?? 'N/A' }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($row['created_At'] ?? now())->format('d-m-Y H:i:s') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-danger">
                                        No records found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>

                        {{ $ivrdata->appends(request()->query())->links('pagination::bootstrap-4') }}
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
        window.location.href = "{{ route('ivrdata') }}";
    }
    $('#overlaysExcel').hide();
</script>

@endsection
