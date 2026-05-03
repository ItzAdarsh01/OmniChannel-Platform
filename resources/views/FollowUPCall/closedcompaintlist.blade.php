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
    #audioModal table thead th {
    text-align: center;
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
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Complaint Number')}}</th>
                                    <!-- <th>{{__('messages.Consumer Number')}}</th> -->
                                    <th>{{__('messages.Resolved By')}}</th>
                                    <th>{{__('messages.Call Recoding')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                    <th>{{__('Feedback')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaintList as $cons )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cons->mobile_no }}</td>
                                    <td>{{ $cons->complain_no }}</td>
                                    <!-- <td>{{ $cons->consumer_no??'N/A' }}</td> -->
                                    <td>{{ LastResolvedByUser($cons->complain_no) }}</td>
                                    <td>
                                     <button onclick="openModelCallRecodingData('{{ $cons->mobile_no }}', '{{ $cons->id }}')" 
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
                                    <td>
                                        @if($cons->qa_score)

                                            @php
                                                $stars = str_repeat('⭐', $cons->qa_score);
                                            @endphp

                                            <div class="p-2 rounded" style="background:#f8f9fa; font-size:13px;">

                                                <span class="badge bg-success mb-1">
                                                    {{ $stars }}
                                                </span><br>

                                                <b>Tone:</b> {{ $cons->agent_tone ?? '-' }} <br>
                                                <b>Prof:</b> {{ $cons->professionalism ?? '-' }} <br>
                                                <b>Clarity:</b> {{ $cons->clarity ?? '-' }} <br>
                                                <b>Empathy:</b> {{ $cons->empathy ?? '-' }}

                                            </div>

                                        @else
                                            <span class="text-muted">No Feedback</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $complaintList->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>

                <div class="modal fade" id="audioModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">🎧 Call Recording & QA Score</h5>
                <button type="button" class="close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <!-- Recording Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        Recording Details
                    </div>
                    <div class="card-body p-2" id="audioContainer"></div>
                </div>

                <!-- QA Section -->
                <div class="card shadow-sm text-center">
                    <div class="card-header bg-success text-white">
                        QA Evaluation
                    </div>

                    <div class="card-body">

                        <form id="qaForm">
                            @csrf
                            <input type="hidden" id="qa_complaint_id" name="complaint_id">

                            <label class="mb-2 fw-bold">Select QA Score</label>

                            <select name="qa_score" id="qa_score" class="form-select w-50 mx-auto mb-3">
                                <option value="">Choose Score</option>
                                <option value="5">⭐ 5 - Excellent</option>
                                <option value="4">⭐ 4 - Good</option>
                                <option value="3">⭐ 3 - Average</option>
                                <option value="2">⭐ 2 - Needs Improvement</option>
                                <option value="1">⭐ 1 - Unacceptable</option>
                            </select>

                            <div class="row text-start mt-3">

                                <div class="col-md-6 mb-2">
                                    <label>Agent Tone(out of 10)</label>
                                    <input type="number" name="agent_tone" class="form-control" min="1" max="10">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label>Professionalism(out of 10)</label>
                                    <input type="number" name="professionalism" class="form-control" min="1" max="10">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label>Clarity(out of 10)</label>
                                    <input type="number" name="clarity" class="form-control" min="1" max="10">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label>Empathy(out of 10)</label>
                                    <input type="number" name="empathy" class="form-control" min="1" max="10">
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary px-4">
                                Submit Score
                            </button>

                        </form>

                    </div>
                </div>

            </div>

        </div>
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
   function openModelCallRecodingData(mobile, complaintId)
    {

                    $('#qa_complaint_id').val(complaintId);

                    $("#overlay").fadeIn(300);

                    $.ajax({
                        url: "{{ url('api/call-recoding') }}/" + mobile,
                        method: 'POST',

                        success: function(response) {

                            $("#overlay").fadeOut(300);

                            // ✅ Safe check
                            if (response.status === 'success' && response.recoding?.data?.length > 0) {

                                let recordings = response.recoding.data;
                                let html = '';

                                html += `
                <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Start</th>
                            <th>End</th>
                            <th>Recording</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                                $.each(recordings, function(index, value){

                                    //  Format duration
                                    let duration = parseFloat(value.length_in_min || 0).toFixed(2);

                                    html += `
                        <tr>
                            <td>${value.start_time || '-'}</td>
                            <td>${value.end_time || '-'}</td>
                            <td>
                                <audio controls style="width:220px;">
                                    <source src="${value.location}" type="audio/mpeg">
                                </audio>
                            </td>
                            <td>
                                <span class="badge bg-info">${duration} min</span>
                            </td>
                        </tr>
                    `;
                                });

                                html += `
                    </tbody>
                </table>
                </div>
                `;

                $('#audioContainer').html(html);
                $('#audioModal').modal('show');

            } else {

                //  No data case
                $('#audioContainer').html(`
                    <div class="text-center p-3">
                        <b>No recordings found</b>
                    </div>
                `);

                $('#audioModal').modal('show');
            }
        },

        error: function(xhr) {

            $("#overlay").fadeOut(300);

            console.error(xhr);

            $('#audioContainer').html(`
                <div class="text-center text-danger p-3">
                    Error loading recording
                </div>
            `);

            $('#audioModal').modal('show');
        }
    });
}

$('#qaForm').submit(function (e) {

    e.preventDefault();

    let complaintId = $('#qa_complaint_id').val();
    let qaScore = $('#qa_score').val();

    if (!complaintId) {
        toastr.error("Complaint ID missing");
        return;
    }

    if (!qaScore) {
        toastr.warning("Please select QA score");
        return;
    }

    //(ALL fields)
    let formData = $(this).serialize();

    $.ajax({
        url: "{{ url('save-qa-score') }}",
        method: "POST",
        data: formData,
        success: function (res) {
            toastr.success("QA Score submitted successfully");
            $('#audioModal').modal('hide');
            window.location.reload();
        },
        error: function () {
            toastr.error("Failed to submit score. Please fill all the fields");
        }
    });
});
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
        window.location.href = `/export-closedcomplaint?${params}`;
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