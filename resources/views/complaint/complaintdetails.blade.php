@extends('main')

@section('dynamic_page')

<!-- Content Wrapper -->
 <link href="{{asset('css/dataTables.dataTables.css')}}" rel="stylesheet">
 <link href="{{asset('css/buttons.dataTables.css')}}" rel="stylesheet">
 
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="top-filter mb-4">
                <div class="row">
                        <div class="col-md-2">
                            <select id="statusFilter" class="form-control">
                                <option value="">{{__('messages.Select Status')}}</option>
                                <option value="1">{{__('messages.Open')}}</option>
                                <option value="2">{{__('messages.Pending')}}</option>
                                <option value="3">{{__('messages.Resolved')}}</option>
                                <option value="4">{{__('messages.Closed')}}</option>
                            </select>
                        </div>
    
                        <div class="col-md-2">
                            <input type="text" id="complaintNumber" class="form-control" placeholder="{{__('messages.Complaint Number')}}">
                        </div>
                        {{-- <div>
                          Id:  {{$id}}
                        </div> --}}
    
                        <div class="col-md-2">
                            <input type="text" id="consumerMobile" class="form-control" placeholder="{{__('messages.Consumer Mobile')}}">
                        </div>
    
                        <div class="col-md-1">
                            <button class="btn btn-primary" id="searchBtn">{{__('messages.Search')}}</button>
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-secondary" id="clearAllBtn">{{__('messages.Clear All')}}</button>
                        </div>
                    </div><!-- row -->
                </div>
            <!-- top-filter -->

            <!-- Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Complaints Details')}}</h6>
                </div>
                <div class="card-body">
                    <div id="table-loader" class="text-center" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="compTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.Complaint No')}}</th>
                                    <th>{{__('messages.Consumer Name')}}</th>
                                    <th>{{__('messages.Consumer Mobile')}}</th>
                                    <th>{{__('messages.Consumer Address')}}</th>
                                    <th>{{__('messages.Area Name')}}</th>
                                    <th>{{__('messages.Complaint Source')}}</th>
                                    <th>{{__('messages.Complaint Priority')}}</th>
                                    <th>{{__('messages.Status')}}</th>
                                    <th colspan="2">{{__('messages.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody id="ComplaintData">
                                <!-- Sample row, replace this with dynamic content -->
                               <!-- Dynamic data will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        @include('layouts.footer')
        <!-- End of Footer -->

    </div>
</div>
<!-- End of Content Wrapper -->





@endsection

@section('scripts')
    <script src="{{asset('js/dataTables.js')}}"></script>
    <script src="{{asset('js/dataTables.buttons.js')}}"></script>
    <script src="{{asset('js/buttons.dataTables.js')}}"></script>
    <script src="{{asset('js/jszip.min.js')}}"></script>
    <script src="{{asset('js/pdfmake.min.js')}}"></script>
    <script src="{{asset('js/vfs_fonts.js')}}"></script>
    <script src="{{asset('js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('js/buttons.print.min.js')}}"></script>
    <script src="{{asset('js/custom.js')}}"></script>

<script>
    $(document).ready(function() {
        $("#table-loader").show(); 
        $("#dataTable").hide();
        let userId="{{$id}}";
        var csrf = $('meta[name="csrf-token"]').attr('content');
        
        
        console.log(csrf);
        // Get the token from localStorage or where it is stored
    var token = localStorage.getItem('auth_token'); // or sessionStorage, cookies, etc.

    // variable to store DataTable instance
    let table;
        // Function to fetch data from API
     console.log(token);
        function fetchComplaints() {
        let status = $("#statusFilter").val();
        let complain_no = $("#complaintNumber").val();
        let mobile_no = $("#consumerMobile").val();

        let data = { id: userId };

        // add any filter if applied
        if (status) data.status = status;
        if (complain_no) data.complain_no = complain_no;
        if (mobile_no) data.mobile_no = mobile_no;

            $.ajax({
                url: "{{ url('/api/get_complaintdetails') }}",
                type: "POST",
                data:data,
                dataType: "json",
                // xhrFields: {
                // withCredentials: true // This ensures cookies are sent with the request
                //            },
                 headers: {
               //'Authorization': 'Bearer ' + token, // Send the token in the header
                'X-CSRF-TOKEN': csrf
             },
                success: function(response) {
                    $("#table-loader").hide();
                    $("#dataTable").fadeIn(500);
                    let tableRows = '';
                    $.each(response, function(index, complaint) {
                        let selectedAction = '';
                
                        // Determine which option should be selected
                        if (complaint.assigned_reassigned_resolved == '1') {
                            selectedAction = 'assign';
                        } else if (complaint.assigned_reassigned_resolved =='2') {
                            selectedAction = 'reassign';
                        } else if (complaint.assigned_reassigned_resolved =='3') {
                            selectedAction = 'resolved';
                        }
                        var textName='';
                        
                        if(complaint.complain_status === '1')
                        {
                            backgroundColor = '#F08080';
                            textName = 'Open';
                            textColor = 'white';

                        }else if(complaint.complain_status === '3'){

                            backgroundColor = '#90EE90';
                            textName = 'Resolved';
                            textColor = 'black';

                        }else if(complaint.complain_status === '2'){

                            backgroundColor = '#F0E68C';
                            textName = 'Pending';
                            textColor = 'black';

                        }else if(complaint.complain_status === '4'){

                            backgroundColor = '#1cc88a';
                            textName = 'Closed';
                            textColor = 'black';

                        }else{
                            backgroundColor = '#8e8c7d';
                            textName = 'N/A';
                            textColor = 'black';
                        }

                        tableRows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${complaint.complain_no || 'N/A'}</td>
                                <td>${complaint.complainant_name || 'N/A'}</td>
                                <td>${complaint.mobile_no || 'N/A'}</td>
                                <td>${complaint.exact_location || 'N/A'}</td>
                                
                                <td>${complaint.area || 'N/A'}</td>
                                <td>${complaint.user_role_id === 4 ? 'CCC Agent' 
                                    : complaint.user_role_id === 8 ? 'Fault Center' 
                                    : 'Unknown'}</td>
                                <td>${complaint.complaint_priority === 1 ? 'High':complaint.complaint_priority === 2 ? 'Moderate' :'Low' }</td>
                                <td style="background-color:${backgroundColor}; color:${textColor}">${textName}</td>
                                
                               
                                <td colspan="2">
                                @if($user_role_id != 12)
                                    <select class="form-control actionDropdown" data-complaint-id="${complaint.id}" data-ho-code="${complaint.ho_code}" data-co-code="${complaint.co_code}" data-do-code="${complaint.do_code}" data-sdo-code="${complaint.sdo_code}">
                                        <option value="">Select Action</option>
                                        <option value="assign" ${selectedAction === 'assign' ? 'selected' : ''}>Assign</option>
                                        <option value="reassign" ${selectedAction === 'reassign' ? 'selected' : ''}>Reassign</option>
                                        <option value="resolved" ${selectedAction === 'resolved' ? 'selected' : ''}>Resolved</option>
                                        <option value="cancel" ${selectedAction === 'cancel' ? 'selected' : ''}>Cancel</option>
                                    </select>
                                @endif
                            <a href="#" class="" id="sentMessage" onClick="openModelData(${complaint.id})" data-toggle="modal" data-target="#largeModal">View</a>
                            <!-- View Modal -->
                            <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
                                <div id="overlay">
                                    <div class="cv-spinner"><span class="spinner"></span></div>
                                </div>
                                <div class="modal-dialog modal-lg" style="max-width: 80%; height: 80%;">
                                    <div class="modal-content" style="height: 100%;">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="myModalLabel">Complaint Description</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        </div>
                                        <div class="modal-body" style="overflow-y: auto;">
                                            <div class="container">
                                                <div id="cf-data-container"></div>
                                            </div>
                                            <h4 class="modal-title" id="myModalLabel">Complaint History:</h4>
                                            <div class="container">
                                                <div id="cf-data-container1"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade resolveModal" id="compResolveModal_${complaint.id}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Resolve Complaint</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form>
                                                <div class="form-group">
                                                    <label for="resolveRemarks_${complaint.id}"><b>Remarks:</b></label>
                                                    <textarea class="form-control" id="resolveRemarks_${complaint.id}" rows="3" placeholder="Enter remarks" required></textarea>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-success resolveBtn" data-complaint-id="${complaint.id}">Resolve</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade cancelModal" id="compCancelModal_${complaint.id}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cancel Complaint</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form>
                                                <div class="form-group">
                                                    <label for="resolveRemarks_${complaint.id}"><b>Remarks:</b></label>
                                                    <textarea class="form-control" id="resolveRemarks_${complaint.id}" rows="3" placeholder="Enter remarks" required></textarea>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-success resolveBtn" data-complaint-id="${complaint.id}">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Assign Modal -->
                            <div class="modal fade" id="compAssignModal_${complaint.id}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Assign Complaint</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body" id="assignOfficerList_${complaint.id}">
                                                    <!-- Officers will be loaded here -->
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary assignBtn" data-complaint-id="${complaint.id}">Assign</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            <!-- Reassign Modal -->
                             <div class="modal fade" id="compReassignModal_${complaint.id}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reassign Complaint</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div id="reassignOfficerList_${complaint.id}">
                                                        <!-- Officers will be loaded here -->
                                                    </div>
                                                    <div class="form-group mt-3">
                                                        <label for="reassignRemarks_${complaint.id}">Remarks:</label>
                                                        <textarea id="reassignRemarks_${complaint.id}" class="form-control" rows="3" placeholder="Enter remarks for reassignment..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-warning reassignBtn" data-complaint-id="${complaint.id}">Reassign</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            <!-- Resolve Modal -->
                            <div class="modal fade resolveModal" id="compResolveModal_${complaint.id}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Resolve Complaint</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form>
                                                <div class="form-group">
                                                    <label for="resolveRemarks_${complaint.id}"><b>Remarks:</b></label>
                                                    <textarea class="form-control" id="resolveRemarks_${complaint.id}" rows="3" placeholder="Enter remarks" required></textarea>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-success resolveBtn" data-complaint-id="${complaint.id}">Resolve</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                            <td></td>
                    </tr>
                `;
                    });
                    $('#ComplaintData').html(tableRows);
                    if (!table) {
                table = $('#compTable').DataTable({
                    layout: {
                        topStart: {
                            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                            pageLength: 50
                        }
                    }
                });
            }
        },
                error: function(xhr) {
                    $("#table-loader").hide();
                    console.error("Error fetching data", xhr);
                }
            });
        }


        // Initial data load
        fetchComplaints();

        // Search functionality (optional, if your API supports filtering)
        $("#searchBtn").click(function() {
            
            $("#table-loader").show(); // 🔹 Show loader on search click
            fetchComplaints();
        });

        // "Clear All" button
        $("#clearAllBtn").click(function () {
            $("#table-loader").show();
            $("#statusFilter").val("");
            $("#complaintNumber").val("");
            $("#consumerMobile").val("");
            fetchComplaints();
        });

            $(document).on('change', '.actionDropdown', function () {
            let complaintId = $(this).data('complaint-id');
            let action = $(this).val();

            if (action === 'assign') {
                $('#compAssignModal_' + complaintId).modal('show');
            } else if (action === 'reassign') {
                $('#compReassignModal_' + complaintId).modal('show');
            } else if (action === 'resolved') {
                $('#compResolveModal_' + complaintId).modal('show');
            }else if (action === 'cancel') {
                $('#compCancelModal_' + complaintId).modal('show');
            }
            });
         
         // Fetch the CSRF token from the meta tag
        // var csrfToken = $('meta[name="csrf-token"]').attr('content');
        // var lastSelectedOfficer = null;
        // Function to fetch officers using the POST method with the extracted codes

        function fetchOfficers(hoCode, coCode, doCode, sdoCode, complaintId, action) {
    $.ajax({
        url: "{{ url('/api/get_officersforassign') }}",  // Update with actual API URL
        type: "POST",
        dataType: "json",
        data: {
            ho_code: hoCode,
            co_code: coCode,
            do_code: doCode,
            sdo_code: sdoCode
        },
        headers: {
            'X-CSRF-TOKEN': csrf 
        },
        success: function(response) {
            // console.log(response);

            let officerList = '';
            
            // Generate radio buttons for main result array
            $.each(response['result'], function(index, officer) {
                console.log(officer);
                officerList += `
                    <div class="form-group">
                        <input type="radio" id="officer_${complaintId}_${officer.id}" 
                               name="officers_${complaintId}" value="${officer.id}">
                        <label for="officer_${complaintId}_${officer.id}">${officer.name}</label>
                    </div>
                `;
            });

            // Dropdown for selecting SDOs
            let sdoDropdown = '<span style="color: red; font-weight: bold;">Please select from below dropdown to select officers from other subdivisions</span>';
            sdoDropdown += `<select id="sdoSelect_${complaintId}" class="form-control">`;
            sdoDropdown += '<option value="">Select SDO</option>'; // Default option

            $.each(response['sdoOfficers'], function(sdoName, officers) {
                sdoDropdown += `<option value="${sdoName}">${sdoName}</option>`;
            });

            sdoDropdown += '</select>';

            // Placeholder for dynamically updating officer list
            let sdoOfficerList = `<div id="sdoOfficerList_${complaintId}"></div>`;

            let finalHtml = officerList + sdoDropdown + sdoOfficerList;

            if (action === "assign") {
                $(`#assignOfficerList_${complaintId}`).html(finalHtml);
                $(`#compAssignModal_${complaintId}`).modal('show');
            } else if (action === "reassign") {
                $(`#reassignOfficerList_${complaintId}`).html(finalHtml);
                $(`#compReassignModal_${complaintId}`).modal('show');
            }

            // Event listener to update officer list when SDO is selected
            $(`#sdoSelect_${complaintId}`).change(function () {
                let selectedSdo = $(this).val();
                // console.log(selectedSdo);
                let officers = response['sdoOfficers'][selectedSdo] || [];

                let officerHtml = '';
                if (officers.length > 0) {
                    officerHtml += '<h5>Select an officer:</h5>';
                    $.each(officers, function(index, officer) {
                        console.log(officer);
                        officerHtml += `
                            <div class="form-group">
                                <input type="radio" id="sdo_officer_${complaintId}_${officer.id}" 
                                       name="officers_${complaintId}" value="${officer.user_id}">
                                <label for="sdo_officer_${complaintId}_${officer.id}">${officer.name}</label>
                            </div>
                        `;
                    });
                } else {
                    officerHtml += '<p style="color: red;">No officers available for the selected subdivision.</p>';
                }

                $(`#sdoOfficerList_${complaintId}`).html(officerHtml);
            });
        },
        error: function(xhr) {
            console.error("Error fetching officer data", xhr);
        }
    });
}

        

        // Handle modal Assign button click
        $(document).on('click', '.assignBtn', function() {
    var complaintId = $(this).data('complaint-id');
    var selectedOfficerId = $(`#assignOfficerList_${complaintId} input[name="officers_${complaintId}"]:checked`).val();
    if (selectedOfficerId) {
        $.ajax({
            url: "{{ url('/api/assign_complaint') }}",
            type: "POST",
            data: {
                complaint_id: complaintId,
                assigned_user_id: selectedOfficerId // Single selected officer ID
            },
            headers: {
                // 'Authorization': 'Bearer ' + token,
                'X-CSRF-TOKEN': csrf
            },
            success: function(response) {
                alert('Complaint assigned successfully!');
                location.reload(); 
                $(`#compAssignModal_${complaintId}`).modal('hide');
                // Keep selected officer checked
                // $(`#officer_${complaintId}_${selectedOfficerId}`).prop('checked', true);

                // Set dropdown value to "assign"
                // $(`.actionDropdown[data-complaint-id='${complaintId}']`).val('assign');
            },
            error: function(xhr) {
                console.error("Error assigning complaint", xhr);
                alert('Error assigning the complaint.');
            }
        });
    } else {
        alert('Please select an officer to assign.');
    }
    });

    //handle Modal Reassign Button click
    $(document).on('click', '.reassignBtn', function() {
    var complaintId = $(this).data('complaint-id');
    var selectedOfficerId = $(`#reassignOfficerList_${complaintId} input[name="officers_${complaintId}"]:checked`).val();
    var reassignRemarks = $(`#reassignRemarks_${complaintId}`).val().trim(); // Get remarks and trim extra spaces

    if (selectedOfficerId && reassignRemarks) {
        $.ajax({
            url: "{{ url('/api/reassign_complaint') }}",
            type: "POST",
            data: {
                complaint_id: complaintId,
                assigned_user_id: selectedOfficerId,
                remarks: reassignRemarks // Pass textarea value
            },
            headers: {
                // 'Authorization': 'Bearer ' + token,
                'X-CSRF-TOKEN': csrf
            },
            success: function(response) {
                alert('Complaint reassigned successfully!');
                location.reload(); 
                $(`#compReassignModal_${complaintId}`).modal('hide');
            },
            error: function(xhr) {
                console.error("Error reassigning complaint", xhr);
                alert('Error reassigning the complaint.');
            }
        });
    } else {
        if (!selectedOfficerId) {
            alert('Please select an officer to reassign.');
        } else if (!reassignRemarks) {
            alert('Please enter remarks for reassignment.');
        }
    }
});

//handle modal resolve button click

$(document).on('click', '.resolveBtn', function() {
    var complaintId = $(this).data('complaint-id');
    var resolveRemarks = $(`#resolveRemarks_${complaintId}`).val().trim(); // Get remarks and trim extra spaces

    if (resolveRemarks) {
        $.ajax({
            url: "{{ url('/api/complaint_resolved') }}",
            type: "POST",
            data: {
                complaint_id: complaintId,
                remarks: resolveRemarks // Pass textarea value
            },
            headers: {
                // 'Authorization': 'Bearer ' + token,
                'X-CSRF-TOKEN': csrf
            },
            success: function(response) {
                alert('Complaint resolved successfully!');
                location.reload(); 
                $(`#compResolveModal_${complaintId}`).modal('hide');
            },
            error: function(xhr) {
                console.error("Error resolving complaint", xhr);
                alert('Error resolving the complaint.');
            }
        });
    } else {
            alert('Please enter remarks for resolving the complaint.');
    }
});

    });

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
                console.log(data);
                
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
                html += '<td>' + data.complaintdetail.consumer_no + '</td>';
                html += '</tr>';

                html += '<tr>';
                html += '<td><strong>Mobile No.:</strong></td>';
                html += '<td>' + data.complaintdetail.mobile_no + '</td>';
                html += '</tr>';

                html += '<tr>';
                html += '<td><strong>Complainant Name:</strong></td>';
                html += '<td>' + data.complaintdetail.complainant_name + '</td>';
                html += '</tr>';

                let date = new Date(data.complaintdetail.complain_date);
                let formattedDate = date.toLocaleDateString('en-GB') + " " + date.toLocaleTimeString();

                html += '<tr>';
                html += '<td><strong>Complaint Date:</strong></td>';
                html += '<td>' + formattedDate + '</td>';
                html += '</tr>';

                html += '<tr>';
                html += '<td><strong>Complaint Status:</strong></td>';
                html += '<td style="background-color:'+backgroundColor+';color:'+textColor+'">' + textName + '</td>';
                html += '</tr>';

                // html += '<tr>';
                // html += '<td><strong>Complaint Closed Date:</strong></td>';
                // html += '<td>' + data.complaintdetail.complain_close_date + '</td>';
                // html += '</tr>';

                // html += '<tr>';
                // html += '<td><strong>Closing Comment:</strong></td>';
                // html += '<td>' + data.complaintdetail.closing_comment + '</td>';
                // html += '</tr>';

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
                html += '<td>' + data.complaintdetail.complain_type + '</td>';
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
                    html1 += '<td>' + (user.remarks?user.remarks:'N/A')+'</td>';
                    html1 += '<td><strong>Last User:</strong></td>';
                    html1 += '<td>' + user.lname +' ('+user.lemail+ ')</td>';
                    html1 += '</tr>';
                });
                var imageUrl1 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_before; 
                var imageUrl2 = "{{ asset('complaints/') }}/"+ data.complaintdetail.complain_no +'/FRT/' + data.complaintdetail.photo_after; 
                html1 += '<tr>';
                    html1 += '<td><strong>Before Photo:</strong></td>';
                    html1 += '<td>';
                    html1 += '<img src="' + imageUrl1 + '" alt="Complaint Image" width="100" height="100" onclick="openImage(this)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
                    html1 += '<span class="no-image-text" style="display:none;">No image available</span>';
                    html1 += '</td>';
                    html1 += '<td><strong>After Photo:</strong></td>';
                    html1 += '<td>';
                    html1 += '<img src="' + imageUrl2 + '" alt="Complaint Image" width="100" height="100" onclick="openImage(this)" style="cursor: pointer;" onerror="this.style.display=\'none\'; this.parentElement.querySelector(\'.no-image-text\').style.display=\'inline\';">';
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
</script>
@endsection
