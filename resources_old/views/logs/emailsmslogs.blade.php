@extends('main')
<style>
      #dataTable_length{
        display:none;
    }
    #dataTable_filter{
        display:none;
    }
    .dataTables_paginate {
        display:none;
    }
    .dataTables_info{
        display:none;
    }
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
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Modules')}}</h1>
                <!-- <a href="{{ url('/dashboard/addmodules') }}" class="btn btn-primary">Add Module</a> -->
            </div>
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Modules')}}</h6>
                </div>
                <div class="card-body border mb-3">
                    <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                    <form id="formSubmit" method="GET" action="{{ route('emailandsmslogs') }}" class="row align-items-end">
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
                        <div class="col-md-2 mb-3">
                            <label for="to_date"><strong>To Date</strong></label>
                            <input type="text" name="to_date" class="form-control" id="to_date" value="{{ request()->get('to_date')??'' }}" placeholder="Select Date">
                            <i class="fa fa-calendar position-absolute" aria-hidden="true" 
                            style="right: 19px; top: 72%; transform: translateY(-50%); cursor: pointer;" 
                            onclick="document.getElementById('to_date').focus();"></i>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Go
                            </button>
                            <!-- <button type="button" class="btn btn-secondary" onclick="excelExport()">
                                <i class="fa fa-file-excel"></i> Excel
                            </button> -->
                            <button type="button" class="btn btn-danger" onclick="resetFilters()">
                                <i class="fa fa-window-restore"></i> Reset 
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.Message')}}</th>
                                    <th>{{__('messages.Message Sent Type')}}</th>
                                    <th>{{__('messages.Send To')}}</th>
                                    <th>{{__('messages.Mode')}}</th>
                                    <th>{{__('messages.Response')}}</th>
                                    <th>{{__('messages.Time')}}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($emailsmslogs as $log)
                                <tr>
                                    <td>{{($log->email_sms ? $log->email_sms :'N/A')}}</td>
                                    <td>{{($log->user_send ? $log->user_send : 'N/A')}}</td>
                                    <td>{{($log->user_to ? $log->user_to : 'N/A')}}</td>
                                    <td>{{($log->mode ? $log->mode : 'N/A')}}</td>
                                    <td>{{$log->api_response ? $log->api_response : 'N/A'}}</td>
                                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                                </tr> 
                                 @endforeach
                               
                            </tbody>
                        </table>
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
    window.location.href = "{{ route('emailandsmslogs') }}"; // Redirect without filters
}
$('#overlaysExcel').hide();
function excelExport() {
    const params = $('#formSubmit').serialize();
    $('#overlaysExcel').show();
    setTimeout(function () {
        window.location.href = `/export-complaints?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
 </script>
@endsection
