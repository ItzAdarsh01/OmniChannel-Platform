@extends('main')
@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Complaints Details')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Complaint No')}}</th>
                                    <th>{{__('messages.Consumer Name')}}</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Complaint Date')}}</th>
                                    <!-- <th>{{__('messages.Area Name')}}</th> -->
                                    <th>{{__('messages.Complaint Source')}}</th>
                                    <th>{{__('messages.Complaint Priority')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                    <th>{{__('messages.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaintList as $cons )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="#" id="sentMessage" onClick="openModelData({{$cons->id}})" data-toggle="modal" data-target="#largeModal" alt="Click and View Complaint">{{ $cons->complain_no??'N/A' }}</a>
                                    </td>
                                    <td>{{ $cons->complainant_name }}</td>
                                    <td>{{ $cons->mobile_no }}</td>
                                    <td>{{ $cons->complain_date ? \Carbon\Carbon::parse($cons->complain_date)->format('d/m/Y') : 'N/A' }} 
                                    {{ $cons->complain_date ? \Carbon\Carbon::parse($cons->complain_date)->format('H:i:s') : 'N/A' }}
                                    </td>
                                    <!-- <td>{{ $cons->area }}</td> -->
                                    <td>
                                        @if($cons->user_role_id == 4)
                                            {{ userDeatils($cons->user_master_id) }}
                                        @elseif($cons->user_role_id == 8)
                                            {{ userDeatils($cons->user_master_id) }}
                                        @else
                                            Admin
                                        @endif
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
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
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

    
    <!-- Complaint View Modal END -->
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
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
                html1 += '<td>' + user.cname +' ('+user.cemail+ ')</td>';
                html1 += '<td><strong>Remark:</strong></td>';
                html1 += '<td>' + user.remarks+'</td>';
                html1 += '<td><strong>Last User:</strong></td>';
                html1 += '<td>' + user.lname +' ('+user.lemail+ ')</td>';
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
    return `${day}/${month}/${year}`;
}
function closeImgModal() {
        document.getElementById('imgModal').style.display = 'none';
    }
function zoomImage(src) {
        document.getElementById('fullImage').src = src;
        document.getElementById('imgModal').style.display = 'block';
    }

</script>
@endsection