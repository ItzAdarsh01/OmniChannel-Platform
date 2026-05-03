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
                <h1 class="h3 mb-0 text-gray-800">{{ $headingName }}</h1>
                
                <button class="btn btn-secondary" onclick="goBack()">
                    ← {{ __('messages.Back') }}
                </button>
            </div>
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Complaints')}}</h6>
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

                        <div class="col-md-2 mb-3">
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
                        <div class="col-md-2 mb-3">
                            <label for="sub_division"><strong>Sub-Division</strong></label>
                            <select name="sdoname" id="sdoname" class="form-control">
                                <option value="">Select Sub-Division</option>
                                <!-- Loop for options -->
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="cStatus"><strong>Filter by Status</strong></label>
                            <select name="cStatus" id="cStatus" class="form-control">
                                <option value="">Search by Status</option>
                                @php 
                                if(request('status') == 'Pending To Assign'){
                                    $selected = 1;
                                }elseif(request('status') == 'Complain Resolved'){
                                    $selected = 3;
                                }elseif(request('status') == 'Assign'){
                                    $selected = 2;
                                }elseif(request('status') == 'Complain Closed'){
                                    $selected = 4;
                                }
                                else{
                                    $selected = request()->get('cStatus');
                                }
                                @endphp
                                <option value="1" {{ $selected == '1' ? 'selected' : '' }} style="color:#F08080;">Open</option>
                                <option value="2" {{ $selected == '2' ? 'selected' : '' }} style="color:#e2af3a;">Pending</option>
                                <option value="3" {{ $selected == '3' ? 'selected' : '' }} style="color:#90EE90;">Resolved</option>
                                <option value="4" {{ $selected == '4' ? 'selected' : '' }} style="color:#316b08;">Closed</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sub_division"><strong>Complain No./Mobile No.</strong></label>
                            <input type="text" name="commobile" placeholder="search by complain no or Mobile" value="{{ request()->get('commobile') }}" class="form-control">
                        </div> 
                        @if(request('status') == 'Callback Required' || request('callback') == '1')
                            <input type="hidden" name="callback" value="1">
                        @endif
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
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.Complaint Number')}}</th>
                                    <th>{{__('messages.Complainant Name')}}</th>
                                    <th>{{__('messages.Consumer Number')}}</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Complaint Date')}}</th>
                                    <th>{{__('messages.Type of complaint')}}</th>
                                    <th>{{__('messages.Category')}}</th>
                                    <th>{{__('messages.SubCategory')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                
                                @foreach ($complaints as $cons)
                                <tr>
                                    <td>{{ ($complaints->currentPage() - 1) * $complaints->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <a href="#" id="sentMessage" onClick="openModelData({{$cons->id}})" data-toggle="modal" data-target="#largeModal" alt="Click and View Complaint">{{ $cons->complain_no??'N/A' }}</a>
                                    </td>
                                    <td>{{ $cons->complainant_name ?? 'N/A' }}</td>
                                    <td>{{ $cons->consumer_no ?? 'N/A'}}</td>
                                    <td>{{ $cons->mobile_no ?? 'N/A' }}</td>
                                    <td>{{ $cons->complain_date??'N/A' }}</td>
                                    <td>{{ typeofComplaint($cons->complain_type_id) ?? 'N/A' }}</td>
                                    <td>{{ $cons->category ?? 'N/A' }}</td>
                                    <td>{{ $cons->subcategory ?? 'N/A' }}</td>
                                    @php $statusData =complaintStatus($cons->complain_status); @endphp
                                    <td style="background-color: {{ $statusData['backgroundColor'] }}; color: {{ $statusData['textColor'] }}; padding: 8px; text-align: center; height: 50px;">
                                        {{ $statusData['textName'] }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $complaints->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        
        </div>
        
        <!-- /.container-fluid -->

    </div>
    <!-- Complaint View Modal START -->
    <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
        <div id="overlay">
            <div class="cv-spinner"><span class="spinner"></span></div>
        </div>
        <div class="modal-dialog modal-lg" style="max-width: 80%; height: 80%;">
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
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body" style="overflow-y: auto;">
                    <div class="container">
                        <div id="cf-data-container">
                            
                        </div>
                    </div>
                    <h4 class="modal-title" id="myModalLabel">Complaint History:</h4>
                    <div class="container">
                        <div id="cf-data-container1"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->
@endsection

@section('scripts')
<script>
    function goBack() {
        window.history.back();
    }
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
            html += '<td><strong>Category:</strong></td><td>' + data.complaintdetail.category + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Sub Category:</strong></td><td>' + data.complaintdetail.subcategory + '</td>';
            html += '<td><strong>CO Name:</strong></td><td>' + data.complaintdetail.co_name + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>DO Name:</strong></td><td>' + data.complaintdetail.do_name + '</td>';
            html += '<td><strong>SDO Name:</strong></td><td>' + data.complaintdetail.sdo_name + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complaint Type:</strong></td><td>' + 
                (data.complaintdetail.is_grievance === 1 ? 'Grievance' : (data.complaintdetail.is_grievance === 2 ? 'Enquiry' : 'N/A')) + '</td>';
            html += '<td><strong>District:</strong></td><td>' + data.complaintdetail.district + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Taluka:</strong></td><td>' + data.complaintdetail.taluka + '</td>';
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
            // // var imageUrl1 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_before; 
            // // var imageUrl2 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_after; 
            // //     html1 += '<tr>';
            // //     html1 += '<td><strong>Before Photo:</strong></td>';
            // //     html1 += '<td><img src="'+imageUrl1+'" alt="Complaint Image" width="100" height="100"></td>';
            // //     html1 += '<td><strong>After Photo:</strong></td>';
            // //     html1 += '<td><img src="'+imageUrl2+'" alt="Complaint Image" width="100" height="100"></td>';
            // //     html1 += '</tr>';
            // // html1 += '</tbody>';
            // // html1 += '</table>';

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
                    
                    var imageUrl1 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_before; 
                        var imageUrl2 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_after; 
                        html1 += '<tr>';
                            html1 += '<td><strong>Before Photo:</strong></td>';
                            html1 += '<td>';
                            html1 += '<img src="' + imageUrl1 + '" alt="Complaint Image" width="100" height="100" onclick="zoomImage(this.src)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
                            html1 += '<span class="no-image-text" style="display:none;">No image available</span>';
                            html1 += '</td>';
                            html1 += '<td><strong>After Photo:</strong></td>';
                            html1 += '<td>';
                            html1 += '<img src="' + imageUrl2 + '" alt="Complaint Image" width="100" height="100" onclick="zoomImage(this.src)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
                            html1 += '<span class="no-image-text" style="display:none;">No image available</span>';
                        html1 += '</td>';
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
        $('#honame').append(`<option value="${ho_code}" ${selected}>${ho_name}</option>`);
    });

    if (selectedHo) {
        $('#honame').val(selectedHo);
        loadCO(selectedHo);
    }
});

// Load CO
//function loadCO(ho_code) {
   // $('#coname').empty().append('<option value="">Select CO</option>');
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
    window.location.href = "{{ route('dashboard.complaintlist') }}"; // Redirect without filters
}
$('#overlaysExcel').hide();
function excelExport() {
    const type_of_complaint = "{{ request('type_of_complaint') }}";
    let params = $('#formSubmit').serialize();
    if(type_of_complaint)
    {
        params += `&type_of_complaint=${encodeURIComponent(type_of_complaint)}`;
    }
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
            // if (diff < 2 * 60 * 60 * 1000) { // 2 hours
            //     $(this).prop('disabled', true);
            // }
            if (diff < 10 * 1000) { // 10 sec
                $(this).prop('disabled', true);
            }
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
</script>
@endsection
