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
                    <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.Complaints Details') }}</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-success me-2">
                            ← Back
                        </a>
                        <!-- <a href="{{route('gpstracking')}}" target="_blank" class="btn btn-primary ml-2">
                             <i class="fas fa-map-marker-alt"></i> GPS Tracking
                        </a> -->
                    </div>
                </div>
                <div class="card-body border mb-3">
                    <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                        <form id="formSubmit" method="GET" action="{{ route('newcomplaintlist') }}" class="row align-items-end">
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
                                <label for="honame"><strong>Office</strong></label>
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
                            <!-- <div class="col-md-2 mb-3">
                                <label for="sub_division"><strong>Sub-Division</strong></label>
                                <select name="sdoname" id="sdoname" class="form-control">
                                    <option value="">Select Sub-Division</option>
                                    
                                </select>
                            </div> -->
                            <div class="col-md-2 mb-3">
                                <label for="cStatus"><strong>Filter by Status</strong></label>
                                <select name="cStatus" id="cStatus" class="form-control">
                                    <option value="">Search by Status</option>
                                    <option value="1" {{ request()->get('cStatus') == '1' ? 'selected' : '' }} style="color:#F08080;">Open</option>
                                    <option value="2" {{ request()->get('cStatus') == '2' ? 'selected' : '' }} style="color:#e2af3a;">Pending</option>
                                    <option value="3" {{ request()->get('cStatus') == '3' ? 'selected' : '' }} style="color:#90EE90;">Resolved</option>
                                    <option value="4" {{ request()->get('cStatus') == '4' ? 'selected' : '' }} style="color:#316b08;">Closed</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="sub_division"><strong>Complain No./Mobile No.</strong></label>
                                <input type="text" name="commobile" placeholder="search by complain no or Mobile" value="{{ request()->get('commobile') }}" class="form-control">
                            </div> 
                            <div class="col-md-2 mb-3">
                                <label for="complaint_from"><strong>Filter by Complaint From</strong></label>
                                <select name="complaint_from" id="complaint_from" class="form-control">
                                    <option value="">Search by Complaint From</option>
                                    <option value="1" {{ request()->get('complaint_from') == '1' ? 'selected' : '' }} ">CCC Agent</option>
                                    <option value="5" {{ request()->get('complaint_from') == '5' ? 'selected' : '' }} ">Email</option>
                                    <option value="2" {{ request()->get('complaint_from') == '2' ? 'selected' : '' }} ">Facebook</option>
                                    <option value="3" {{ request()->get('complaint_from') == '3' ? 'selected' : '' }} ">WhatsApp</option>
                                    <option value="4" {{ request()->get('complaint_from') == '4' ? 'selected' : '' }} ">Twitter</option>
                                </select>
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
                    @if(isset($taggedComplaints) && $taggedComplaints->count() > 0)

                        <div class="alert alert-warning">

                            <strong>🔔 New Tagged Complaints:</strong>

                            <ul class="mb-0">
                                @foreach($taggedComplaints as $tag)
                                    <li>
                                        <b>{{ $tag->complain_no }}</b> - {{ $tag->notes }}
                                    </li>
                                @endforeach
                            </ul>

                        </div>

                        @endif
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.Complaint No')}}</th>
                                    <th>Customer Name</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Complaint Date')}}</th>
                                    <!-- <th>{{__('messages.SDO Name')}}</th> -->
                                     <th>Notes/Tagging</th>
                                   @if($user_role_id == 2 || $user_role_id == 4)
                                    <!-- <th>Callback</th> -->
                                    @endif
                                    <th>{{__('messages.Complaint From')}}</th>
                                    <th>{{__('messages.Complaint Source')}}</th>
                                    <th>{{__('messages.Complaint Priority')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                    <th style="width:173.486px !important;">{{__('messages.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaintList as $cons )
                                <tr>
                                    <td>{{ ($complaintList->currentPage() - 1) * $complaintList->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <a href="#" id="sentMessage" onClick="openModelData({{$cons->id}})" data-toggle="modal" data-target="#largeModal" alt="Click and View Complaint">{{ $cons->complain_no??'N/A' }}</a>
                                    </td>
                                    <td>{{ $cons->complainant_name }}</td>
                                    {{-- <td>{{ $cons->mobile_no }}</td> --}}
                                    <td>
                                        <div class="d-flex flex-column align-items-center">
                                            <span>{{ $cons->mobile_no }}</span>
                                            
                                            @if($cons->mobile_no && $cons->mobile_no != 'N/A')
                                                <!-- <button type="button" 
                                                    class="btn btn-sm btn-success mt-1 eyebeam-call" 
                                                    data-mobile="{{ $cons->mobile_no }}"
                                                    style="padding: 2px 8px; font-size: 0.75rem;">
                                                    <i class="fas fa-phone-alt"></i> Call
                                                </button> -->
                                                <button type="button" class="btn btn-sm btn-success mt-1" onclick="openDialer('{{ $cons->mobile_no }}')">
                                                    <i class="fas fa-phone-alt"></i> Call
                                                </button>
                                            @endif
                                        </div>
                                        <!-- <button onclick="openDialer()">Open Dialer</button> -->
                                    </td>
                                    <td>{{ $cons->complain_date ? $cons->complain_date : 'N/A' }} 
                                    </td>
                                    <!-- <td>{{ sdoName($cons->co_code,$cons->do_code,$cons->sdo_code)->sdo_name??'N/A' }}</td> -->
                                    <!-- @if($user_role_id == 2 || $user_role_id == 4)
                                    <td>
                                        <select class="form-control form-control-sm callback-trigger" 
                                                data-id="{{ $cons->id }}" 
                                                data-current="{{ $cons->callback_required }}"
                                                style="width: 80px;">
                                            <option value="1" {{ $cons->callback_required == 1 ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ $cons->callback_required == 0 ? 'selected' : '' }}>No</option>
                                        </select>
                                    </td>
                                    @endif -->
                                    <td>
                                        <button class="btn btn-warning btn-sm" 
                                            onclick="openTagModal('{{ $cons->complain_no }}')">
                                            Tag/Transfer
                                        </button>
                                    </td>
                                    <td>
                                        @if($cons->complaint_from == 1)
                                            <i class="fas fa-phone-alt text-primary"></i> CCC Agent
                                        @elseif($cons->complaint_from == 2)
                                            <i class="fab fa-facebook text-primary"></i> Facebook
                                        @elseif($cons->complaint_from == 3)
                                            <i class="fab fa-whatsapp text-success"></i> WhatsApp
                                        @elseif($cons->complaint_from == 4)
                                            <i class="fab fa-twitter text-info"></i> Twitter
                                        @elseif($cons->complaint_from == 5)
                                            <i class="fas fa-envelope text-primary"></i> Email
                                        @else
                                            <i class="fa fa-mobile text-info"></i> Mobile
                                        @endif
                                    </td>
                                    <td>
                                        {{ userDeatils($cons->user_master_id) ??'N/A' }}
                                    </td>
                                    <td>
                                        @if($cons->complaint_priority == 1)
                                            <button type="button" class="btn btn-outline-danger btn-sm">High</button>
                                        @elseif($cons->complaint_priority == 2)
                                            <button type="button" class="btn btn-outline-info btn-sm">Moderate</button>
                                        @else
                                            <button type="button" class="btn btn-outline-warning btn-sm">Low</button> 
                                        @endif
                                    </td>
                                    @php $statusData =complaintStatus($cons->complain_status); @endphp
                                    <td style="background-color: {{ $statusData['backgroundColor'] }}; color: {{ $statusData['textColor'] }}; padding: 8px; text-align: center; height: 50px;">
                                        {{ $statusData['textName'] }}
                                    </td>
                                    <td>
                                        @if($user_role_id != 12)
                                        <select class="form-control" id="selectData" onchange="complaintProcessModel('{{$cons->complain_no??'0'}},{{$cons->ho_code??'0'}},{{$cons->co_code??'0'}},{{$cons->do_code??'0'}},{{$cons->sdo_code??'0'}}','{{$cons->id??'0'}}', this.value)">
                                            <option value="">Select Action</option>
                                            @if(checkAssigned($cons->complain_no) ==0)
                                                <option value="assign" @selected($cons->assigned_reassigned_resolved == 1) style="color:#F08080;">Assign</option>
                                            @endif
                                            <option value="reassign" @selected($cons->assigned_reassigned_resolved == 2) style="color:#563d7c;">Reassign</option>
                                            <option value="resolved" @selected($cons->assigned_reassigned_resolved == 3) style="color:#90EE90;">Resolved</option>
                                            <!-- <option value="cancel" @selected($cons->assigned_reassigned_resolved == 4) style="color:#d01469;">Cancel</option> -->
                                        </select>
                                        @endif
                                        @if($user_role_id == 2 || $user_role_id == 4)
                                         <button class="btn btn-outline-secondary btn-sm mt-1" onclick="followUpSDO('{{ $cons->complain_no ?? '0' }}')"data-complain-no="{{ $cons->complain_no ?? '0' }}" >
                                                Follow Up
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $complaintList->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
                <div class="modal fade" id="tagModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5>Tag Complaint</h5>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" id="tag_complaint_no">

                                <label>Select Supervisor</label>
                                <select id="tag_agent" class="form-control">
                                    <option value="">Select Supervisor</option>
                                </select>

                                <label class="mt-2">Notes</label>
                                <textarea id="tag_notes" class="form-control"></textarea>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-primary" onclick="submitTag()">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Complaint Process Model START -->
    <div class="modal fade" id="complaintProcessModelOpen" tabindex="-1" role="dialog" aria-labelledby="complaintProcessLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title" id="complaintProcessLabel">{{__('messages.Complaint Process')}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                <div id="overlays"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                    <form id="complaintAssign-form">
                        <div id="">
                        <input type="hidden" name="complaint_id" id="complaint_id">
                        <input type="hidden" name="complaint_AsignType" id="complaint_AsignType">
                            <div class="modal-body" id="assignOfficerList">
                                <!-- Officers will be loaded here -->
                            </div>
                            <div class="row" id="remarks">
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
    <!-- Complaint Process Model END-->
   <!-- Follow-Up Modal Start -->
        <div class="modal fade" id="followUpModal" tabindex="-1" aria-labelledby="followUpModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="followUpForm">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">Add Follow-Up Remark</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <input type="hidden" name="complain_no" id="modalComplainNo">
                <div class="mb-3">
                    <label for="remark" class="form-label">Remark</label>
                    <textarea class="form-control" name="remark" id="remark" rows="3" required></textarea>
                </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
            </form>
        </div>
        </div>

    <!-- Follow-Up Modal End -->
    <!-- Complaint View Modal START -->
    <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
        <div id="overlay">
            <div class="cv-spinner"><span class="spinner"></span></div>
        </div>
            <div class="modal-dialog modal-lg" style="max-width: 80%; height: 80%;" id="printableArea">
                <div class="modal-content" style="height: 100%;">
                    <div id="imgModal" onclick="this.style.display='none'" style="display:none; position:fixed;top:0;left:0;width:100%;height:100%; z-index:1000; text-align:center;">
                        <span onclick="closeImgModal()" 
                            style="position:absolute; top:10px; right:25px; color:white; font-size:30px; font-weight:bold; cursor:pointer;">
                            &times;
                        </span>
                        
                        <img id="fullImage" style="margin-top:50px;max-width:90%;max-height:90%;">
                </div>
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Complaint Description</h4>
                    <div class="text-right mt-2" style="margin-left: 12px;">
                        <button class="btn btn-primary" onclick="printDiv('printableArea')"><i class="fa fa-print" aria-hidden="true"></i></button>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body" style="overflow-y: auto;">
                    <div class="container">
                        <div id="cf-data-container">
                        </div>
                    </div>
                    <h4 class="modal-title ab-history-title" id="myModalLabel">Complaint History:</h4>
                    <div class="container">
                        <div id="cf-data-container1"></div>
                        
                    </div>
                    
                </div>
                
            </div>
            
        </div>
    </div>
    
    <!-- Complaint View Modal END -->
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
function openTagModal(complaintNo) {

$('#tag_complaint_no').val(complaintNo);

$.get('/api/get-agents', function(res){

    let html = '<option value="">Select Supervisor</option>';

    res.forEach(agent => {
        html += `<option value="${agent.id}">${agent.name}</option>`;
    });

    $('#tag_agent').html(html);
    $('#tagModal').modal('show');
});
}

function submitTag() {

    $.ajax({
        url: '/tag-complaint',
        method: 'POST',
        data: {
            complaint_no: $('#tag_complaint_no').val(),
            assigned_agent_id: $('#tag_agent').val(),
            notes: $('#tag_notes').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function () {
            alert('Transferred successfully');
            location.reload();
        }
    });
}


function printDiv(divId) {
    var content = document.getElementById(divId).innerHTML;
    var printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<style>body{font-family: Arial;} table{width:100%;border-collapse:collapse;} th, td{border:1px solid #ccc;padding:8px;text-align:left;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(content);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
</script>
<script>
function complaintProcessModel(e, complaint_id, selectedValue){
    $('#complaintProcessModelOpen').modal('show');
    var csrf = $('meta[name="csrf-token"]').attr('content');
    $(document).ajaxSend(function() {
        $("#overlays").fadeIn(300);
    });
    if(selectedValue === 'resolved' || selectedValue ==='cancel'){
        $(`#assignOfficerList`).hide();
    }else{
        $(`#assignOfficerList`).show();
    }
    if(selectedValue === 'assign'){
        $('#remarks').hide();
    }else{
        $('#remarks').show();
    }
    let values = e.split(","); 
    $('#complaint_id').val(complaint_id);
    $('#complaint_AsignType').val(selectedValue);
    // console.log("Complain No:", values[0]); 
    $.ajax({
        url: "{{ url('/api/get_officersforassign') }}",
        type: "POST",
        dataType: "json",
        data: {
            ho_code: values[1],
            co_code: values[2],
            do_code: values[3],
            sdo_code: values[4]
            },
        headers: {
            // 'Authorization': 'Bearer ' + token, // Send the token in the header
            'X-CSRF-TOKEN': csrf 
        },
        success: function(data) {
            // console.log(data);
    setTimeout(function() {
        $("#overlays").fadeOut(300);
    }, 500);
    if (selectedValue === 'resolved' || selectedValue === 'cancel') {
        $(`#assignOfficerList`).hide();
    } else {
        $(`#assignOfficerList`).show();
        let officerList = '';
        $.each(data['result'], function(index, officer) {
            
            officerList += `
                <div class="form-group">
                    <input type="radio" id="officer_${values[1]}_${officer.user_id}" 
                        name="assigned_user_id" value="${officer.user_id}">
                    <label for="officer_${values[1]}_${officer.user_id}">${officer.name}  | <span style="color:#a31c59">SDO Name : (${officer.sdo_name})</span></label>
                </div>`;
        });

        // Searchable textbox for SDOs
        let sdoSearchBox = '<span style="color: red; font-weight: bold;">Type below to search officers from other subdivisions</span>';
        sdoSearchBox += `<input type="text" id="sdoSearch_${values[1]}" class="form-control" placeholder="Search SDO...">`;
        sdoSearchBox += `<div id="sdoSearchResults_${values[1]}" class="list-group" style="max-height: 200px; overflow-y: auto;"></div>`;

        // Placeholder for dynamically updating the officer list for SDO
        let sdoOfficerList = `<div id="sdoOfficerList_${values[1]}"></div>`;

        // Combine the main officer list, search box, and officer list
        let finalHtml = officerList + sdoSearchBox + sdoOfficerList;

        // Insert the HTML content into the #assignOfficerList element
        $(`#assignOfficerList`).html(finalHtml);

        // Search functionality for the textbox
        $(`#sdoSearch_${values[1]}`).on('keyup', function() {
            let searchText = $(this).val().toLowerCase();
            let sdoResults = '';

            if (searchText.length > 0) {
                // Filter SDOs based on the search text
                $.each(data['sdoOfficers'], function(sdoName, officers) {
                    if (sdoName.toLowerCase().includes(searchText)) {
                        sdoResults += `
                            <a href="#" class="list-group-item list-group-item-action" data-sdo="${sdoName}">${sdoName}</a>
                        `;
                    }
                });

                if (sdoResults === '') {
                    sdoResults = '<div class="list-group-item">No matching SDOs found</div>';
                }
            } else {
                sdoResults = '<div class="list-group-item">Start typing to search...</div>';
            }

            // Update the search results div
            $(`#sdoSearchResults_${values[1]}`).html(sdoResults);

            // Handle click on a search result
            $(`#sdoSearchResults_${values[1]} a`).off('click').on('click', function(e) {
                e.preventDefault();
                let selectedSdo = $(this).data('sdo');
                $(`#sdoSearch_${values[1]}`).val(selectedSdo); // Set the selected SDO in the textbox
                $(`#sdoSearchResults_${values[1]}`).empty(); // Clear the results

                // Fetch and display officers for the selected SDO
                let officers = data['sdoOfficers'][selectedSdo] || [];
                let officerHtml = '';
                if (officers.length > 0) {
                    officerHtml += '<h5>Select an officer:</h5>';
                    $.each(officers, function(index, officer) {
                        officerHtml += `
                            <div class="form-group">
                                <input type="radio" id="sdo_officer_${values[1]}_${officer.id}" 
                                       name="assigned_user_id" value="${officer.user_id}">
                                <label for="sdo_officer_${values[1]}_${officer.id}">${officer.name}</label>
                            </div>
                        `;
                    });
                } else {
                    officerHtml += '<p style="color: red;">No officers available for the selected subdivision.</p>';
                }
                $(`#sdoOfficerList_${values[1]}`).html(officerHtml);
            });
        });
    }
},
        error: function(xhr) {
            console.error("Error resolving complaint", xhr);
            //alert('Error resolving the complaint.');
        }
    });
}

// Complaint Assign
$('#complaintAssign-form').on('submit', function(e) {
    e.preventDefault(); // Prevent the default form submission
    var formData = $(this).serialize(); // Serialize the form data (including rating)
    $(document).ajaxSend(function() {
        $("#overlays").fadeIn(300);
    });

    $.ajax({
        url: "{{ route('complaint-assign-process') }}", // The route to send the data to
        method: 'POST', // Using POST method
        data: formData, // The serialized form data (including rating)
        success: function(response) {
            if (response.success) {
                document.getElementById("complaintAssign-form").reset();
                setTimeout(function() {
                    $("#overlays").fadeOut(300);
                }, 500);
                $('#complaintProcessModelOpen').modal('hide');
                toastr.success('Complaint Processed successfully!', 'Success');
                window.location.reload();
            } else if (response.errors) {
                // Handle validation errors
                setTimeout(function() {
                    $("#overlays").fadeOut(300);
                }, 500);
                var errorMessages = '';
                $.each(response.errors, function(key, value) {
                    errorMessages += value + '\n';
                });
                toastr.error(errorMessages, 'Error');
            }
        },
        error: function() {
            alert('Something went wrong!'); // Handle any unexpected errors
        }
    });
});
// Complaint Record View
function openModelData(e){
    $('#largeModal').modal('show');
    $(document).ajaxSend(function() {
        $("#overlay").fadeIn(300);
    });
    $.ajax({
        url: "{{ url('/api/complaint-record/') }}/"+e,
        type: "GET",
        headers: {
            // 'Authorization': 'Bearer ' + token,
            //'X-CSRF-TOKEN': csrf
        },
        dataType: "json",
        success: function(data) {
                   
            var html = '';
            var html1 = '';
            var tableRows = '';
            var textName='';
            var backgroundColor='';
            var textColor='';
            // console.log(data.complaintdetail)
            if(data.complaintdetail.complain_status === '1')
            {
                backgroundColor = '#F08080';
                textName = 'Open';
                textColor = 'white';

            }else if(data.complaintdetail.complain_status === '3'){

                backgroundColor = '#90EE90';
                textName = 'Resolved';
                textColor = 'black';

            }else if(data.complaintdetail.complain_status === '2'){

                backgroundColor = '#F0E68C';
                textName = 'Pending';
                textColor = 'black';

            }else if(data.complaintdetail.complain_status === '4'){

                backgroundColor = '#1cc88a';
                textName = 'Closed';
                textColor = 'black';

            }else{
                backgroundColor = '#8e8c7d';
                textName = 'N/A';
                textColor = 'black';
            }
            // var imageUrl = "{{ asset('complaints') }}/"+ data.complaintdetail.complain_no +'/' + data.complaintdetail.complaint_image; 
            var complaintNo = data.complaintdetail.complain_no;
            
            html += '<table class="table table-bordered">';
            html += '<tbody>';

            html += '<tr>';
            html += '<td><strong>Complaint No.:</strong></td><td>' + data.complaintdetail.complain_no + '</td>';
            html += '<td><strong>Consumer No.:</strong></td><td>' + (data.complaintdetail.consumer_no ?? 'N/A') + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Mobile No.:</strong></td><td>' + data.complaintdetail.mobile_no + '</td>';
            html += '<td><strong>Email:</strong></td><td>' + (data.complaintdetail.email ?? 'N/A') + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complainant Name:</strong></td><td>' + data.complaintdetail.complainant_name + '</td>';
            html += '<td><strong>Address:</strong></td><td>' + data.complaintdetail.exact_location + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complaint Date:</strong></td><td>' + 
                    (data.complaintdetail.complain_date ? data.complaintdetail.complain_date : 'N/A') + '</td>';
            html += '<td><strong>Status:</strong></td><td style="background-color:'+backgroundColor+';color:'+textColor+'">' + textName + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Resolved Date:</strong></td><td>' + 
                ((data.complaint_history.length > 0 && ['3', '4'].includes(data.complaintdetail.complain_status)) 
                    ? data.complaint_history[0].original_create_date : 'N/A') + '</td>';
            html += '<td><strong>Closed Date:</strong></td><td>' + 
                (data.complaint_followup?.closed_date ? data.complaint_followup.closed_date : 'N/A') + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Closing Comment:</strong></td><td>' + 
                        (data.complaint_followup?.remark ?? 'N/A') + '</td>';
            html += '<td><strong>Type of complaint:</strong></td><td>' + (data.complaintdetail.name_en) + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Category:</strong></td><td>' + data.complaintdetail.category + '</td>';
            html += '<td><strong>Sub Category:</strong></td><td>' + data.complaintdetail.subcategory + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>CO Name:</strong></td><td>' + data.complaintdetail.co_name + '</td>';
            html += '<td><strong>DO Name:</strong></td><td>' + data.complaintdetail.do_name + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>SDO Name:</strong></td><td>' + data.complaintdetail.sdo_name + '</td>';
            html += '<td><strong>Complaint Type:</strong></td><td>' + 
                (data.complaintdetail.is_grievance === 1 ? 'Grievance' : (data.complaintdetail.is_grievance === 2 ? 'Enquiry' : 'N/A')) + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>District:</strong></td><td>' + data.complaintdetail.district + '</td>';
            html += '<td><strong>Taluka:</strong></td><td>' + data.complaintdetail.taluka + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Area:</strong></td><td>' + data.complaintdetail.area + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Description:</strong></td><td colspan="3">' + data.complaintdetail.description + '</td>';
            html += '</tr>';
            // Display Multiple Images
            html += `<tr><td><strong>Complaint Images:</strong></td><td>`;
            // console.log(data.complaintdetail.complaint_image);
            if (data.complaintdetail.complaint_image) {
                let images = data.complaintdetail.complaint_image.split(','); // Split the string into an array

                images.forEach(function (image) {
                    html += `<img src="${image.trim()}" alt="Complaint Image" width="100" height="100" style="margin:5px;">`;
                });
            } else {
                html += "No images available";
            }
            html += '</tbody>';
            html += '</table>';

            // html1 += '<table class="table table-bordered">';
            // html1 += '<tbody>';
            // html1 += '<ul class="timeline">';
            // data.complaint_history.forEach(user => {
            //     const inputDate = user.original_create_date ?? 'N/A';
            //     let monthName = 'N/A';
            //     let day = 'N/A';
            //     if (inputDate !== 'N/A') {
            //         const [d, m, y] = inputDate.split('/');
            //         const parsedDate = new Date(parseInt(y), parseInt(m) - 1, parseInt(d));
            //         const monthNames = [
            //             "January", "February", "March", "April", "May", "June",
            //             "July", "August", "September", "October", "November", "December"
            //         ];
            //         day = parsedDate.getDate();
            //         monthName = monthNames[parsedDate.getMonth()];
            //     }
            //     html1 += '<li class="timeline-item mb-5">';
            //     html1 += '<div class="timeline-badge">' + day + '<br><small>' + monthName + '</small></div>';
            //     html1 += '<div class="timeline-content">';
            //     html1 += '<h6 class="fw-bold mb-1">Current User: ' + user.cname + ' (' + (user.csdo_name ?? 'N/A') + ')</h6>';
            //     html1 += '<p class="text-muted mb-1"><strong>Last User:</strong> ' + user.lname + ' (' + (user.lsdo_name ?? 'N/A') + ')</p>';
            //     html1 += '<p class="mb-1"><strong>Date:</strong> ' + inputDate + '</p>';
            //     html1 += '<p class="mb-0"><strong>Remark:</strong> ' + (user.remarks ?? 'N/A') + '</p>';
            //     html1 += '</div>';
            //     html1 += '</li>';
            // });
            // html1 += '</ul>';
            // var imageUrl1 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_before; 
            //     var imageUrl2 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_after; 
            //     html1 += '<tr>';
            //         html1 += '<td><strong>Before Photo:</strong></td>';
            //         html1 += '<td>';
            //         html1 += '<img src="' + imageUrl1 + '" alt="Complaint Image" width="100" height="100" onclick="zoomImage(this.src)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
            //         html1 += '<span class="no-image-text" style="display:none;">No image available</span>';
            //         html1 += '</td>';
            //         html1 += '<td><strong>After Photo:</strong></td>';
            //         html1 += '<td>';
            //         html1 += '<img src="' + imageUrl2 + '" alt="Complaint Image" width="100" height="100" onclick="zoomImage(this.src)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
            //         html1 += '<span class="no-image-text" style="display:none;">No image available</span>';
            //     html1 += '</td>';
            //         html1 += '</tr>';
            //     html1 += '</tbody>';
            //     html1 += '</table>';
            html1 += '<table class="table table-bordered">';
            html1 +='<thead>';
            html1 +='<tr>';
            html1 +='<th>Sr No</th>'
            html1+='<th>Date/Time</th>';
            html1+='<th>Action Taken By</th>';
            html1+='<th>Currently Assigned To</th>';
            html1+='<th>Action</th>';
            html1+='<th>Remark</th>';
            html1+='</thead>';
            html1+= '<tbody>';
            let totalCount = data.combined_history.length;
            data.combined_history.forEach((user, index) => {
                // console.log(index);
                // console.log(user.last_complain_owner);
                // console.log(user.current_complain_owner);
                let action = '';
                
                const isLast = (index === data.combined_history.length - 1);
                if (isLast) {
                    action = (user.last_complain_owner !== user.current_complain_owner) ? 'Assign' : 'Resolved';
                } else {
                    if(user.last_complain_owner && user.current_complain_owner)
                    {
                        action = (user.last_complain_owner !== user.current_complain_owner) ? 'Reassign' : 'Resolved';
                    }
                    if(user.complaint_status && user.complaint_status == 10)
                    {
                        action = 'Follow Up';
                    }
                    if(user.complaint_status && user.complaint_status == 4)
                    {
                        action = 'Closed';
                        action += '<br><span style="font-size: 12px; font-weight: normal;">(consumer follow-up)</span>';
                    }
                }
                //  bottom to top serial number
                const serialNumber = totalCount - index+1;
                html1 += '<tr>';
                html1 += '<td>' + serialNumber + '</td>';
                html1 += '<td>' + (user.complain_date ?? 'N/A') + '</td>';
                html1 += '<td>' + (user.action_taken_by ?? '') + '</td>';
                html1 += '<td>'+ (user.assigned_user_name ?? '')+ '</td>';
                html1 += '<td style="font-weight:bold; padding:8px;">' + action + '</td>';
                html1 += '<td>' + (user.remarks || user.remark || 'N/A') + '</td>';
                html1 += '</tr>';
            });

            html1 += '<tr style="background-color:#f9f9f9; border-bottom:1px solid #ccc;">';
            html1 += '<td>1</td>';
            html1 += '<td>'+data.complaintdetail.complain_date+'</td>';
            html1 += '<td style="padding:8px;">' + data.complaintdetail.name+ '</td>';
            html1 += '<td style="padding:8px;">N/A</td>';
            html1 += '<td style="font-weight:bold; padding:8px;">Create</td>';
            html1 += '<td style="padding:8px;">N/A</td>';
            html1 += '</tr>';
            
                html1 += '</tbody>';
                html1 += '</table>';   
                
            setTimeout(function() {
                $("#overlay").fadeOut(300);
            }, 500);
            $('#cf-data-container').html(html);
            $('#cf-data-container1').html(html1);
        },
        error: function(xhr) {
            console.error("Error resolving complaint", xhr);
            //alert('Error resolving the complaint.');
        }
    });

var html=``;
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
function closeImgModal() {
        document.getElementById('imgModal').style.display = 'none';
    }
function zoomImage(src) {
        document.getElementById('fullImage').src = src;
        document.getElementById('imgModal').style.display = 'block';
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
        $('#honame').append(`<option value="${ho_code}" ${selected} selected>${ho_name}</option>`);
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
    $.get("/api/get-sdo-names/" + co_code+'/'+do_code, function(data){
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

// $('#formSubmit select, #formSubmit input').on('change', function () {
//     $('#formSubmit').submit();
// });
function resetFilters() {
    window.location.href = "{{ route('newcomplaintlist') }}"; // Redirect without filters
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

function followUpSDO(complainNo) {
    // Store complainNo in modal hidden input
    $('#modalComplainNo').val(complainNo);
    $('#remark').val(''); // clear previous input
    // Open the modal
    const modal = new bootstrap.Modal(document.getElementById('followUpModal'));
    modal.show();
}


$(document).ready(function () {
    // Disable buttons if already followed up recently
    $('button[data-complain-no]').each(function () {
        const complainNo = $(this).data('complain-no');
        const disabledAt = localStorage.getItem(`followup_disabled_${complainNo}`);
        if (disabledAt) {
            const now = new Date().getTime();
            const diff = now - parseInt(disabledAt);
            if (diff < 2 * 60 * 60 * 1000) { // 2 hours
                $(this).prop('disabled', true);
            }
            // if (diff < 10 * 1000) { // 10 sec
            //     $(this).prop('disabled', true);
            // }
        }
    });

    // Handle follow-up form submit
    $('#followUpForm').submit(function (e) {
        e.preventDefault();

        const complainNo = $('#modalComplainNo').val();
        const remark = $('#remark').val();
        const token = '{{ csrf_token() }}';

        $.ajax({
            url: "{{ route('followupSDO.store') }}",
            type: 'POST',
            data: {
                complain_no: complainNo,
                remark: remark,
                _token: token
            },
            success: function (response) {
                // Disable the specific follow-up button
                const button = $(`button[data-complain-no="${complainNo}"]`);
                button.prop('disabled', true);

                // Store timestamp to prevent re-submission for 2 hours
                const now = new Date().getTime();
                localStorage.setItem(`followup_disabled_${complainNo}`, now);

                // Close modal and show success
                alert(response.message);
                // $('#followUpModal').modal('hide');
                window.location.reload(); 
            },
            error: function (xhr) {
                alert('Failed to save follow-up. Please try again.');
            }
        });
    });
});

$(document).ready(function() {
    $('.callback-trigger').on('change', function() {
        var $select = $(this);
        var complaintId = $select.data('id');
        var newValue = $select.val();
        var oldValue = $select.data('current');
        var statusText = (newValue == 1) ? 'Yes' : 'No';

        // 1. Show Confirmation Alert
        if (confirm("Do you want to change the Callback status to " + statusText + "?")) {
            
            // 2. Perform AJAX Update
            $.ajax({
                url: "{{ route('update.callback.status') }}", // Ensure this route exists in web.php
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: complaintId,
                    callback_required: newValue
                },
                success: function(response) {
                    if (response.success) {
                        alert("Status updated successfully!");
                        // Update the data-current attribute to the new value
                        $select.data('current', newValue);
                    } else {
                        alert("Error: Could not update status.");
                        $select.val(oldValue); // Revert dropdown
                    }
                },
                error: function(xhr) {
                    alert("System error occurred.");
                    $select.val(oldValue); // Revert dropdown
                }
            });

        } else {
            // If user clicks 'Cancel', revert the dropdown to previous value
            $select.val(oldValue);
        }
    });
});
</script>
<!-- <script>
document.addEventListener('DOMContentLoaded', function() {
    // Static Configuration
    const SIP_CONFIG = {
        id: "1001",
        pass: "1111",
        ip: "10.0.3.123"
    };

    $('.eyebeam-call').on('click', function() {
        const mobile = $(this).data('mobile');
        
        if (mobile) {
            /**
             * Standard Eyebeam/Softphone URI 
             * Format: sip:number@server_ip
             * Note: Eyebeam must be set as the default 'sip' protocol handler in Windows
             **/
            const dialUri = `sip:${mobile}@${SIP_CONFIG.ip}`;
            
            // Log for debugging
            console.log(`Dialing ${mobile} using SIP ID: ${SIP_CONFIG.id}`);
            
            // Trigger the call
            window.location.href = dialUri;
        } else {
            alert("No mobile number found for this complaint.");
        }
    });
});
</script> -->

<script>
    let dialerWindow = null;

    function openDialer(mobile) {
        dialerWindow = window.open(
            `http://10.0.3.123/agc/vicidial.php?VD_login=test&VD_pass=1111&VD_campaign=TEST_IN&phone_login=3434&phone_pass=1111&dial_number=${mobile}`,
            "dialerWindow",
            "width=1200,height=800"
        );
    }

    document.addEventListener('DOMContentLoaded', function () {

        $('.eyebeam-call').on('click', function () {
            const mobile = $(this).data('mobile');

            if (!mobile || mobile === 'N/A') {
                alert("No mobile number found.");
                return;
            }

            try {
                if (dialerWindow && !dialerWindow.closed) {

                    dialerWindow.document.vicidial_form.MDPhonENumbeR.value = mobile;
                    dialerWindow.document.vicidial_form.MDLeadID.value = '';

                    dialerWindow.NeWManuaLDiaLCalLSubmiT('NOW', 'YES');

                } else {
                    alert("Dialer not open. Click 'Open Dialer' first.");
                }

            } catch (e) {
                console.error(e);
                alert("Connection issue with dialer.");
            }
        });

    });
</script>
@endsection