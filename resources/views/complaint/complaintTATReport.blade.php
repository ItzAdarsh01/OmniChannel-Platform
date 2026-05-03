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
    .table-container {
        max-height: 350px;
        overflow: auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    thead th {
        position: sticky;
        top: 0;
        background: #c54f85;
        color: #fff;
        padding: 10px 15px;
        font-weight: 600;
        text-align: left;
    }

    tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
        background-color: #f0f8ff;
    }

    .status-pending {
        background: #ffeb3b;
        padding: 4px 8px;
        border-radius: 4px;
        color: #333;
        font-weight: 500;
    }

    .priority-high {
        background: #f44336;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: bold;
    }
</style>
@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List Customer Feed Back')}}</h6>
                    <a href="{{ url()->previous() }}" class="btn btn-success">
                        ← Back
                    </a>
                </div>
                <div class="card-body border mb-3">
                    <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                    <form id="formSubmit" class="row align-items-end">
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

                        <!-- <div class="col-md-3 mb-3">
                            <label for="honame"><strong>DGVCL</strong></label>
                            <select name="honame" id="honame" class="form-control" readonly>
                            </select>
                        </div> -->
                        <!-- <div class="col-md-3 mb-3">
                            <label for="circle"><strong>Circle</strong></label>
                            <select name="coname" id="coname" class="form-control">
                                <option value="">Select Circle</option>
                                
                            </select>
                        </div> -->
                        <!-- <div class="col-md-3 mb-3">
                            <label for="division"><strong>Division</strong></label>
                            <select name="doname" id="doname" class="form-control">
                                <option value="">Select Division</option>
                                
                            </select>
                        </div> -->
                        <!-- Sub-Division -->
                        <!-- <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Sub-Division</strong></label>
                            <select name="sdoname" id="sdoname" class="form-control">
                                <option value="">Select Sub-Division</option>
                                
                            </select>
                        </div> -->
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Complain No./Mobile No.</strong></label>
                            <input type="text" name="commobile" placeholder="search by complain no or Mobile" value="{{ request()->get('commobile') }}" class="form-control">
                        </div> 
                        <div class="col-md-3 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Go
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="excelExport()">
                                <i class="fa fa-file-excel"></i> Excel
                            </button>
                            <button type="button" class="btn btn-danger" onclick="resetFilters()">
                                <i class="fa fa-window-restore"></i> Reset 
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Complaint Number')}}</th>
                                    <!-- <th>{{__('messages.Consumer Number')}}</th> -->
                                    <th>{{__('messages.Complaint Date/Time')}}</th>
                                    <th>{{__('messages.Assign Time')}}</th>
                                    <th>{{__('messages.Total Assign Time')}}</th>
                                    <th>{{__('messages.Complaint Resolved Time')}}</th>
                                    <th>{{__('messages.Complaint Closed Time')}}</th>
                                    <th>{{__('messages.Total Time')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($response->data as $cons )
                                <tr>
                                    <td>{{ ($complaintList->currentPage() - 1) * $complaintList->perPage() + $loop->iteration }}</td>
                                    <td>{{ $cons->complaintDetail->complain_no }}</td>
                                    <!-- <td>{{ $cons->complaintDetail->consumer_no??'N/A' }}</td> -->
                                    <td>{{ $cons->complaintDetail->complain_date ?? 'N/A' }}</td>
                                    @if($cons->complaintHistoryAssign !='')
                                        <td>{{ $cons->complaintHistoryAssign->original_Assign_date?? 'N/A' }}</td>
                                    @else
                                        <td>N/A</td>
                                    @endif
                                    @if($cons->complaintHistoryAssign !='')
                                        <td>{{ timeCalculate($cons->complaintDetail->complain_date, $cons->complaintHistoryAssign->original_Assign_date) }}</td>
                                    @else
                                        <td>N/A</td>
                                    @endif
                                    @if($cons->complaintHistoryList !='')
                                    <td>{{ $cons->complaintHistoryList->original_create_date?? 'N/A' }}</td>
                                    @else
                                    <td>N/A</td>
                                    @endif
                                    @if($cons->complaintFollowupList !='')
                                    <td>{{ $cons->complaintFollowupList->closed_date ?? 'N/A' }}</td>
                                    @else
                                    <td>N/A</td>
                                    @endif
                                    <?php
                                        $startDateStr = $cons->complaintDetail->complain_date;
                                        $endDateStr = $cons->complaintHistoryList->original_create_date ?? null;

                                        if ($startDateStr && $endDateStr) {
                                            // Create DateTime objects using the correct format
                                            $start = DateTime::createFromFormat('d/m/Y H:i:s', $startDateStr);
                                            $end = DateTime::createFromFormat('d/m/Y H:i:s', $endDateStr);

                                            if ($start && $end) {
                                                $diffInSeconds = abs($end->getTimestamp() - $start->getTimestamp());

                                                $hours = floor($diffInSeconds / 3600);
                                                $minutes = floor(($diffInSeconds % 3600) / 60);
                                                $seconds = $diffInSeconds % 60;

                                                $formattedDiff = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                                            } else {
                                                $formattedDiff = 'Invalid date';
                                            }
                                        } else {
                                            $formattedDiff = 'N/A';
                                        }
                                        ?>

                                        <td>
                                            <?= $formattedDiff ?>
                                        </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $complaintList->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<script>
    // Filter Area
const selectedHo = "{{ request('honame') }}";
const selectedCo = "{{ request('coname') }}";
const selectedDo = "{{ request('doname') }}";
const selectedSdo = "{{ request('sdoname') }}";
const selectedDistrict = "{{ request('district') }}";

// Load HO
$.get("/api/get-ho-names", function(data){
    $.each(data, function(ho_code, ho_name) {
        const selected = (ho_code == selectedHo) ? 'selected' : '';
        $('#honame').append(`<option value="${ho_code}" ${selected}>${ho_name}</option>`);
    });

    if (selectedHo) {
        $('#honame').val(selectedHo);
        loadCO(selectedHo);
    }
});

// Load CO
//function loadCO(ho_code) {
    //$('#coname').empty().append('<option value="">Select CO</option>');
    var ho_code =1;
    $.get("/api/get-co-names/" + ho_code, function(data){
        $.each(data, function(co_code, co_name) {
            const selected = (co_code == selectedCo) ? 'selected' : '';
            $('#coname').append(`<option value="${co_code}" ${selected}>${co_name}</option>`);
        });

        if (selectedCo) {
            $('#coname').val(selectedCo);
            loadDO(selectedCo);
        }
    });
//}

// Load DO
function loadDO(co_code) {
    $('#doname').empty().append('<option value="">Select DO</option>');
    $.get("/api/get-do-names/" + co_code, function(data){
        $.each(data, function(do_code, do_name) {
            const selected = (do_code == selectedDo) ? 'selected' : '';
            $('#doname').append(`<option value="${do_code}" ${selected}>${do_name}</option>`);
        });

        if (selectedDo) {
            $('#doname').val(selectedDo);
            loadSDO(selectedDo);
        }
    });
}

// Load SDO
function loadSDO(do_code) {
    let co_code = $('#coname').val();
    $('#sdoname').empty().append('<option value="">Select SDO</option>');
    $.get("/api/get-sdo-names/"+co_code+'/'+ do_code, function(data){
        $.each(data, function(sdo_code, sdo_name) {
            const selected = (sdo_code == selectedSdo) ? 'selected' : '';
            $('#sdoname').append(`<option value="${sdo_code}" ${selected}>${sdo_name}</option>`);
        });

        if (selectedSdo) {
            $('#sdoname').val(selectedSdo);
            loadDistricts(selectedSdo);
        }
    });
}

// Load Districts
function loadDistricts(sdo_code) {
    $('#district').empty().append('<option value="">Select District</option>');
    $.get("/api/get-districts/" + sdo_code, function(data){
        $.each(data, function(_, name){
            const selected = (name == selectedDistrict) ? 'selected' : '';
            $('#district').append(`<option value="${name}" ${selected}>${name}</option>`);
        });

        if (selectedDistrict) {
            $('#district').val(selectedDistrict);
        }
    });
}
    $('#honame').on('change', function() {
        loadCO(this.value);
    });
    $('#coname').on('change', function() {
        loadDO(this.value);
    });
    $('#doname').on('change', function() {
        loadSDO(this.value);
    });
    $('#sdoname').on('change', function() {
        loadDistricts(this.value);
    });
function resetFilters() {
    window.location.href = "{{ route('complainttatreport') }}"; // Redirect without filters
}
$('#overlaysExcel').hide();
// function excelExport() {
//     const params = $('#formSubmit').serialize();
//     $('#overlaysExcel').show();
//     setTimeout(function () {
//         window.location.href = `/export-complaints?${params}`;
//         setTimeout(() => $('#overlaysExcel').hide(), 2000);
//     }, 500);
// }
function excelExport() {
    const params = $('#formSubmit').serialize();
    $('#overlaysExcel').show();
    setTimeout(function () {
        window.location.href = `/export-tatreport?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
</script>
@endsection