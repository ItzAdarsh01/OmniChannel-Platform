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
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of closed complain')}}</h6>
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

                        <div class="col-md-3 mb-3">
                            <label for="honame"><strong>DGVCL</strong></label>
                            <select name="honame" id="honame" class="form-control" readonly>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="circle"><strong>Circle</strong></label>
                            <select name="coname" id="coname" class="form-control">
                                <option value="">Select Circle</option>
                                <!-- Loop for options -->
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="division"><strong>Division</strong></label>
                            <select name="doname" id="doname" class="form-control">
                                <option value="">Select Division</option>
                                <!-- Loop for options -->
                            </select>
                        </div>
                        <!-- Sub-Division -->
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Sub-Division</strong></label>
                            <select name="sdoname" id="sdoname" class="form-control">
                                <option value="">Select Sub-Division</option>
                                <!-- Loop for options -->
                            </select>
                        </div>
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
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Complaint Number')}}</th>
                                    <th>{{__('messages.Consumer Number')}}</th>
                                    <th>{{__('messages.Call Recoding')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaintList as $cons )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cons->mobile_no }}</td>
                                    <td>{{ $cons->complain_no }}</td>
                                    <td>{{ $cons->consumer_no??'N/A' }}</td>
                                    <td>
                                     <button onclick="openModelCallRecodingData({{ $cons->mobile_no }})" 
                                            class="btn btn-sm btn-success">
                                            🔊 View Recording
                                        </button>
                                    </td>
                                    <td>
                                        @if($cons->complain_status == 4)
                                        <span style="background-color:#d4edda; color:#155724; padding:6px 12px; border-radius:20px; font-weight:600; font-size:14px; display:inline-block;">
                                            Closed
                                        </span>
                                        @else
                                        @endif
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
    <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
    <div id="overlay"><div class="cv-spinner"><span class="spinner"></span></div></div>    
    <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">{{__('messages.Call Recoding')}} (<span id="mobileBind">🔊</span>)</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div id="audioContainer">
                    <div class="modal-body"></div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
   function openModelCallRecodingData(e) {
    $(document).ajaxSend(function() {$("#overlay").fadeIn(300);});
    $('#largeModal').modal('show');
    $('#mobileBind').html(e);
    $.ajax({
        url: "{{ url('api/call-recoding') }}/"+e, // The route to send the data to
        method: 'POST', // Using POST method
        //data: formData, // The serialized form data
        success: function(response) {
            if (response.status ==='success') {
                setTimeout(function(){$("#overlay").fadeOut(300);},500);
                var recordings = response.recoding.data;
                var html = '';
                html += `
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Total Call Duration</th>
                                    <th>Recording</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;
                $.each(recordings, function(index, value){
                    var fileUrl = value.location; 
                    var startDate = formatDate(value.start_time) || 'N/A';  
                    var endDate = formatDate(value.end_time) || 'N/A';
                    var callDuration = value.length_in_min || 'N/A';
                    html += `
                            <tr>
                                <td>${startDate}</td>
                                <td>${endDate}</td>
                                <td>${callDuration}</td>
                                <td>
                                    <audio controls style="width:150px;">
                                        <source src="${fileUrl}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </td>
                            </tr>
                        `;
                    });
                    html += `
                                </tbody>
                            </table>
                        `;
                $('#audioContainer .modal-body').html(html);
                $('#largeModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#largeModal').modal('show');
            }else if (response.errors) {
                // Handle validation errors
                setTimeout(function(){$("#overlay").fadeOut(300);},500);
                var errorMessages = '';
                $.each(response.errors, function(key, value) {
                    errorMessages += value + '\n';
                });
                toastr.error(errorMessages, 'Error')
            }
        },
        error: function() {
            setTimeout(function(){$("#overlay").fadeOut(300);},500);
            toastr.error('Something went wrong!')
        }
    });
}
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
    window.location.href = "{{ route('closedcomplaintlist') }}"; // Redirect without filters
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
function formatDate(dateStr) {
    const date = new Date(dateStr);

    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
    const year = date.getFullYear();

    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');

    return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
}
</script>
@endsection