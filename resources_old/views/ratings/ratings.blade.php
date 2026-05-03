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
                <h1 class="h3 mb-0 text-gray-800">{{__($headingName)}}</h1>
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
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.Complaint Number')}}</th>
                                    <th>{{__('messages.Complainant Name')}}</th>
                                    <th>{{__('messages.Consumer Number')}}</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Rating')}}</th>
                                    <th>{{__('messages.Remark')}}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($complaints as $cons)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="#" id="sentMessage" onClick="openModelData({{$cons->id}})" data-toggle="modal" data-target="#largeModal" alt="Click and View Complaint">{{ $cons->complain_no??'N/A' }}</a>
                                    </td>
                                    <td>{{ $cons->complainant_name ?? 'N/A' }}</td>
                                    <td>{{ $cons->consumer_no ?? 'N/A'}}</td>
                                    <td>{{ $cons->mobile_no ?? 'N/A' }}</td>
                                    <td>{{ $cons->rating ?? 'N/A' }}</td>
                                    <td>{{ $cons->remark ?? 'N/A' }}</td>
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
    <!-- End of Main Content -->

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
            html += '<td><strong>Complaint No.:</strong></td>';
            html += '<td>' + data.complaintdetail.complain_no + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Consumer No.:</strong></td>';
            html += '<td>' + (data.complaintdetail.consumer_no == null ? 'N/A' : data.complaintdetail.consumer_no) + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Mobile No.:</strong></td>';
            html += '<td>' + data.complaintdetail.mobile_no + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complainant Name:</strong></td>';
            html += '<td>' + data.complaintdetail.complainant_name + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complaint Date:</strong></td>';
            html += '<td>' + 
                (data.complaintdetail && data.complaintdetail.complain_date 
                    ? formatDate(data.complaintdetail.complain_date) 
                    : 'N/A')
             + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complaint Status:</strong></td>';
            html += '<td style="background-color:'+backgroundColor+';color:'+textColor+'">' + textName + '</td>';
            html += '</tr>';
            html += '<tr>';
            html += '<td><strong>Complaint Resolved Date:</strong></td>';
            html += '<td>' + 
            ((data.complaint_history.length>0 && (data.complaintdetail.complain_status == '3' || data.complaintdetail.complain_status == '4'))? formatDate(data.complaint_history[0].original_create_date):'N/A')  + '</td>';
            html += '</tr>';
            html += '<tr>';
            html += '<td><strong>Complaint Closed Date:</strong></td>';
            html += '<td>' + 
                (data.complaint_followup && data.complaint_followup.closed_date 
                ? formatDate(data.complaint_followup.closed_date) 
                : 'N/A') + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Closing Comment:</strong></td>';
            html += '<td>' + (data.complaint_followup && data.complaint_followup.remark ? data.complaint_followup.remark : 'N/A') + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Category:</strong></td>';
            html += '<td>' + data.complaintdetail.category + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Sub Category:</strong></td>';
            html += '<td>' + data.complaintdetail.subcategory + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Complaint Type:</strong></td>';
            html += '<td>' + (data.complaintdetail.is_grievance === 1 ? 'Grievance' : (data.complaintdetail.is_grievance === 2 ? 'Enquiry' : 'N/A')) + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>District:</strong></td>';
            html += '<td>' + data.complaintdetail.district + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Taluka:</strong></td>';
            html += '<td>' + data.complaintdetail.taluka + '</td>';
            html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Area:</strong></td>';
            html += '<td>' + data.complaintdetail.area + '</td>';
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

            html += `</td></tr>`;

            // html += '<tr>';
            // html += '<td><strong>Complaint Image:</strong></td>';
            // html += '<td><img src="'+imageUrl+'" alt="Complaint Image" width="100" height="100"></td>';
            // html += '</tr>';

            html += '<tr>';
            html += '<td><strong>Description:</strong></td>';
            html += '<td>' + data.complaintdetail.description + '</td>';
            html += '</tr>';

            html += '</tbody>';
            html += '</table>';

            html1 += '<table class="table table-bordered">';
            html1 += '<tbody>';
            data.complaint_history.forEach(user => {
                html1 += '<tr>';
                html1 += '<td><strong>Current User.:</strong></td>';
                html1 += '<td>' + user.cname +' ('+(user.csdo_name ? user.csdo_name : 'N/A')+ ')</td>';
                html1 += '<td><strong>Remark:</strong></td>';
                html1 += '<td>' + user.remarks+'</td>';
                html1 += '<td><strong>Last User:</strong></td>';
                html1 += '<td>' + user.lname +' ('+(user.lsdo_name ? user.lsdo_name : 'N/A')+ ')</td>';
                html1 += '</tr>';
            });
            // var imageUrl1 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_before; 
            // var imageUrl2 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_after; 
            //     html1 += '<tr>';
            //     html1 += '<td><strong>Before Photo:</strong></td>';
            //     html1 += '<td><img src="'+imageUrl1+'" alt="Complaint Image" width="100" height="100"></td>';
            //     html1 += '<td><strong>After Photo:</strong></td>';
            //     html1 += '<td><img src="'+imageUrl2+'" alt="Complaint Image" width="100" height="100"></td>';
            //     html1 += '</tr>';
            // html1 += '</tbody>';
            // html1 += '</table>';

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
    window.location.href = "{{ route('complaints.by.rating') }}"; // Redirect without filters
}
$('#overlaysExcel').hide();
function excelExport() {
    const rating = "{{ request('rating') }}";
    let params = $('#formSubmit').serialize();
    if(rating)
    {
        params+= `&rating=${encodeURIComponent(rating)}`;    
    }
    $('#overlaysExcel').show();
    console.log("params:",params);
    setTimeout(function () {
        window.location.href = `/export-complaints?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
</script>
@endsection