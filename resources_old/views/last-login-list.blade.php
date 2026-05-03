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
    .blinking {
        animation: blinkingText 2s infinite;
    }
    @keyframes blinkingText {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }
</style>
@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">List Of Last Login User's</h6>
                    <!-- <a href="{{ url()->previous() }}" class="btn btn-success">
                        ← Back
                    </a> -->
                    
                </div>
                <div class="card-body border mb-3">
                    <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                    <form id="formSubmit" class="row align-items-end">
                        <!-- <div class="col-md-2 mb-3">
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
                        </div> -->

                        <div class="col-md-3 mb-3">
                            <label for="honame"><strong>DGVCL</strong></label>
                            <select name="honame" id="honame" class="form-control" readonly>
                                <!-- <option value="">Select DGVCL</option> -->
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="circle"><strong>Circle</strong></label>
                            <select name="coname" id="coname" class="form-control">
                                <option value="">Select Circle</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="division"><strong>Division</strong></label>
                            <select name="doname" id="doname" class="form-control">
                                <option value="">Select Division</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Sub-Division</strong></label>
                            <select name="sdoname" id="sdoname" class="form-control">
                                <option value="">Select Sub-Division</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Status(Online/Offline)</strong></label>
                            <select name="login_status" id="login_status" class="form-control">
                                <option value="">Select login status</option>
                                <option value="1" style="color: #28a745;" class="blinking" {{ request('login_status') == '1' ? 'selected' : '' }}>● Online</option>
                                <option value="0" style="color: #6c757d;" {{ request('login_status') == '0' ? 'selected' : '' }}>● Offline</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Select User Type</strong></label>
                            <select name="roleid" id="roleid" class="form-control">
                                <option value="">Select User Type</option>
                                @foreach($userRole as $userRoles)
                                    <option value="{{$userRoles->id}}" {{ (request('roleid') == $userRoles->id) ? 'selected' : ''; }}>{{$userRoles->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>User Name/Email ID</strong></label>
                            <input type="text" name="commobile" placeholder="search by User Name/Email ID" value="{{ request()->get('commobile') }}" class="form-control">
                        </div> 
                        <div class="col-md-3 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> {{__('messages.Go')}}
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="excelExport()">
                                <i class="fa fa-file-excel"></i> {{__('messages.Excel')}}
                            </button>
                            <button type="button" class="btn btn-danger" onclick="resetFilters()">
                                <i class="fa fa-window-restore"></i> {{__('messages.Reset')}} 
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
                                    <th>{{__('messages.User Name')}}</th>
                                    <th>{{__('messages.Email ID')}}</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Last Login IP')}}</th>
                                    <th>{{__('messages.Last Login Time')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($userLastLogin as $cons)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $cons->name ? $cons->name : 'N/A' }} | 
                                        <span style="color:#d01469">({{ $cons->sdo_name ? $cons->sdo_name : 'N/A' }})</span>
                                    </td>
                                    <td>{{ $cons->email ? $cons->email : 'N/A' }}</td>
                                    <td>{{$cons->mobile_no ? $cons->mobile_no : 'N/A'}}</td>
                                    @php
                                        $ip = $cons->ip;
                                        $color = str_starts_with($ip, '103.') ? 'blue' :
                                                (str_starts_with($ip, '152.') ? 'green' :
                                                (str_starts_with($ip, '49.') ? 'orange' : 'black'));
                                    @endphp
                                    <td><span style="color: {{ $color }}">{{ $ip??'N/A' }}</span></td>
                                    <td>
                                    @if (!empty($cons->last_login))
                                        @php
                                            $loginTime = \Carbon\Carbon::createFromFormat('d/m/Y H:i:s', $cons->last_login);
                                            $now = \Carbon\Carbon::now();
                                            $diffInSeconds = $loginTime->diffInSeconds($now);
                                            $interval = \Carbon\CarbonInterval::seconds($diffInSeconds)->cascade();
                                        @endphp

                                        {{ $loginTime->format('d/m/Y H:i:s') }}<br>
                                        <small class="text-muted" style="color: #d01469 !important;">
                                            ({{ $interval->d }} days {{ $interval->h }} hours {{ $interval->i }} minutes {{ $interval->s }} seconds ago)
                                        </small>
                                    @else
                                        N/A
                                    @endif
                                    </td>
                                    <td>
                                        @if($cons->login_status == 1)
                                            <span style="color: #28a745;" class="blinking">● Online</span>
                                        @else
                                            @if($cons->last_login)
                                                <span style="color: #6c757d;">● Offline</span>
                                            @else
                                                <span class="text-muted" style="color: #e74a3b !important;">Never Logged In</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $userLastLogin->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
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
    window.location.href = "{{ route('last-login') }}"; // Redirect without filters
}
$('#overlaysExcel').hide();
function excelExport() {
    const params = $('#formSubmit').serialize();
    $('#overlaysExcel').show();
    setTimeout(function () {
        window.location.href = `/export-user?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
</script>
@endsection