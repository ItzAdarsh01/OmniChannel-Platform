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
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List Follow Up Call')}}</h6>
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

                        <!-- <div class="col-md-2 mb-3">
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
                            <label for="sub_division"><strong>Select Type</strong></label>
                            <select name="c_type" id="c_type" class="form-control">
                                <option value="">Select Type</option>
                                <option value="1" {{ (request('c_type') ==1)? 'Selected':'' }}>Grievance</option>
                                <option value="2" {{ (request('c_type') ==2)? 'Selected':'' }}>Enquiry</option>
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
                                    <!-- <th>{{__('messages.Consumer Number')}}</th> -->
                                    <th>{{__('messages.Complaint Date')}}</th>
                                    {{-- <th>{{__('messages.Type')}}</th> --}}
                                    <th>{{__('messages.Status')}}</th>
                                    <th>{{__('messages.Follow Up Attempts')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaintList as $cons )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cons->mobile_no ? $cons->mobile_no : 'N/A' }}</td>
                                    <td>{{ $cons->complain_no ? $cons->complain_no : 'N/A' }}</td>
                                    <!-- <td>{{ $cons->consumer_no ? $cons->consumer_no : 'N/A' }}</td> -->
                                    <td>{{ $cons->complain_date ? $cons->complain_date : 'N/A' }}
                                    </td>
                                    {{-- <td>{{ $cons->complain_type }}</td> --}}
                                    <td>
                                        @if($cons->complain_status == 1)
                                            Open
                                        @elseif($cons->complain_status == 2)
                                            Pending
                                        @elseif($cons->complain_status == 3)
                                            <button type="button" class="btn btn-info" onClick="openModelData({{ $cons->id }})">Resolved</button>
                                        @else
                                        @endif
                                    </td>
                                    <td>{{ followUpAttempt($cons->id) ?? 0 }}</td>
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
                <h4 class="modal-title" id="myModalLabel">{{__('messages.Complaint Follow Up')}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                
                <div class="modal-body">
                    <form id="rating-form">
                        <input type="hidden" name="pkID" id="complaintMasterPKID">
                        <div id="cf-data-container">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="honame">{{__('messages.Status')}}</label><span class="red">*</span>
                                        <select name="status" class="form-control actionDropdown" id="statusDropdown">
                                            <option value="4" selected>Final Closed</option>
                                            <option value="0">User Didn't Pick Call</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="hidden" name="rating" id="rating" value="">
                                        <label for="honame">{{__('messages.Rating')}}</label><span class="red">*</span>
                                        <div class="star-rating">
                                            <span class="star" data-rating="1">&#9733;</span>
                                            <span class="star" data-rating="2">&#9733;</span>
                                            <span class="star" data-rating="3">&#9733;</span>
                                            <span class="star" data-rating="4">&#9733;</span>
                                            <span class="star" data-rating="5">&#9733;</span>
                                        </div>
                                        <!-- <select name="rating" class="form-control actionDropdown">
                                            <option disabled selected>Select Rating</option>
                                            <option value="1">Rating 1</option>
                                            <option value="2">Rating 2</option>
                                            <option value="3">Rating 3</option>
                                            <option value="4">Rating 4</option>
                                            <option value="5">Rating 5</option>
                                        </select> -->
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="honame">{{__('messages.Remark')}}</label><span class="red">*</span>
                                        <textarea name="remark" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">{{__('messages.Save')}}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
   function openModelData(e) {
    //alert(e)
    $('#complaintMasterPKID').val(e);
    $('#largeModal').modal('show');
}

$('#statusDropdown').on('change', function () {
    let selected = $(this).val();
    if (selected == 0) { // User Didn't Pick Call
        $('textarea[name="remark"]').closest('.form-group').parent().hide(); // Hide label + textarea only
        $('#rating').closest('.form-group').parent().hide();                 // Hide rating field
        $('.star').hide();                                                   // Hide custom stars if any
    } else {
        $('textarea[name="remark"]').closest('.form-group').parent().show();
        $('#rating').closest('.form-group').parent().show();
        $('.star').show();
    }
});

$(document).ready(function() {
    // Set initial star rating value
    var selectedRating = 0;

    // Handle click event for star rating
    $('.star').on('click', function() {
        selectedRating = $(this).data('rating'); // Get the rating from the clicked star

        // Update the hidden input with the selected rating
        $('#rating').val(selectedRating);

        // Highlight the stars (change color to show selected rating)
        $('.star').each(function() {
            var starRating = $(this).data('rating');
            if (starRating <= selectedRating) {
                $(this).addClass('selected');
            } else {
                $(this).removeClass('selected');
            }
        });
    });

    // Handle form submission
    $('#rating-form').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        var formData = $(this).serialize(); // Serialize the form data (including rating)
        $(document).ajaxSend(function() {
            $("#overlay").fadeIn(300);
        });

        $.ajax({
            url: "{{ route('complaint-final-submit') }}", // The route to send the data to
            method: 'POST', // Using POST method
            data: formData, // The serialized form data (including rating)
            success: function(response) {
                if (response.success) {
                    document.getElementById("rating-form").reset();
                    setTimeout(function() {
                        $("#overlay").fadeOut(300);
                    }, 500);
                    $('#largeModal').modal('hide');
                    toastr.success('Your data was saved successfully!', 'Success');
                    window.location.reload();
                } else if (response.errors) {
                    // Handle validation errors
                    setTimeout(function() {
                        $("#overlay").fadeOut(300);
                    }, 500);
                    var errorMessages = '';
                    $.each(response.errors, function(key, value) {
                        errorMessages += value + '\n';
                    });
                    alert(errorMessages); // Display validation errors
                }
            },
            error: function() {
                alert('Something went wrong!'); // Handle any unexpected errors
            }
        });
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
    window.location.href = "{{ route('followuplist') }}"; // Redirect without filters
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
// by Adarash
function excelExport() {
    const params = $('#formSubmit').serialize();
    $('#overlaysExcel').show();
    setTimeout(function () {
        window.location.href = `{{ route('export.followuplist') }}?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
</script>
@endsection