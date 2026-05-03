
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
        url: "{{ url('api/get_officersforassign') }}",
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
            console.log(data);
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

            html1 += '<table class="table table-bordered">';
            html1 += '<tbody>';
            data.complaint_history.forEach(user => {
                html1 += '<tr style="background-color:#f9f9f9; border-bottom:1px solid #ccc;">';
                html1 += '<td style="font-weight:bold; padding:8px;">Current User:</td>';
                html1 += '<td style="padding:8px;">' + user.cname + 
                        ' (' + (user.csdo_name || 'N/A') + ' | ' + 
                        (user.original_create_date ? user.original_create_date : 'N/A') + ')</td>';

                html1 += '<td style="font-weight:bold; padding:8px;">Remark:</td>';
                html1 += '<td style="padding:8px;">' + (user.remarks ?? 'N/A') + '</td>';

                html1 += '<td style="font-weight:bold; padding:8px;">Last User:</td>';
                html1 += '<td style="padding:8px;">' + user.lname + 
                        ' (' + (user.lsdo_name || 'N/A') + ')</td>';
                html1 += '</tr>';
            });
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