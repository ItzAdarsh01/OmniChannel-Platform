@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }
    body {
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
}

/* Glass Card */
.modern-card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.modern-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

/* Inputs */
.modern-input {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
}

.modern-input:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
}

/* Section title */
.section-title {
    font-weight: 600;
    color: #4f46e5;
    margin-bottom: 15px;
}

/* Button */
.btn-modern {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    border: none;
    border-radius: 12px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-modern:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(99,102,241,0.4);
}

/* Textarea styling */
textarea {
    border-radius: 12px !important;
}

/* Smooth fade animation */
.fade-in {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-group {
    position: relative;
}

.form-group label {
    position: absolute;
    top: -8px;
    left: 10px;
    background: white;
    padding: 0 5px;
    font-size: 12px;
    color: #6366f1;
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

<form id="replyForm">

@csrf

<!-- ================= EMAIL SECTION ================= -->
<div class="modern-card p-4 mb-4 fade-in">
    <h5 class="section-title">📧 Email Reply</h5>

    <div class="row g-3">

        <div class="col-md-12">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control modern-input"
                value="COMPLAINT ACKNOWLEDGEMENT BY CYFUTURE OMNICHANNEL PROCESS" readonly>
        </div>

        <!-- TO -->
        <div class="col-md-4">
            <label>To</label>
            <input type="text" name="to_email" class="form-control modern-input"
                value="{{ $email->from_identity }}">
        </div>

        <!-- CC MULTIPLE -->
        <div class="col-md-4">
            <label>CC</label>
            <div id="ccContainer">
                <input type="text" name="cc_email[]" class="form-control mb-2">
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCC()">+ Add CC</button>
        </div>

        <!-- BCC MULTIPLE -->
        <div class="col-md-4">
            <label>BCC</label>
            <div id="bccContainer">
                <input type="text" name="bcc_email[]" class="form-control mb-2"
                    placeholder="Add BCC">
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addBCC()">+ Add BCC</button>
        </div>

    </div>
</div>

<h5 class="section-title">📝 Complaint Details</h5>
<!-- ================= COMPLAINT FORM ================= -->
<div class="card shadow p-4">

<div class="row g-3">

<div class="col-md-4">
<label>Select Type</label>
<select name="is_grievance" class="form-control modern-input" onchange="inputHide(this.value)">
<option value="1" selected>Grievance</option>
<option value="2">Enquiry</option>
</select>
</div>

<div class="col-md-4">
<label>Consumer Number *</label>
<input type="text" name="consumer_no" class="form-control modern-input">
</div>

<div class="col-md-4">
<label>Consumer Name *</label>
<input type="text" name="complainant_name" class="form-control modern-input"
value="{{ $email->from_name }}">
</div>

<div class="col-md-4">
<label>Contact No *</label>
<input type="text" name="mobile_no" class="form-control modern-input">
</div>

<div class="col-md-4">
<label>Email *</label>
<input type="text" name="email" class="form-control modern-input"
value="{{ $email->from_identity }}">
</div>

<div class="col-md-4">
<label>Type of Complaint *</label>
<select name="type_of_complaint" id="type_of_complaint" class="form-control modern-input" onchange="fetchCategories()"></select>
</div>

<div class="col-md-4">
<label>Category *</label>
<select name="category" id="c_category" class="form-control modern-input" onchange="fetchSubcategories()"></select>
</div>

<div class="col-md-4">
<label>SubCategory *</label>
<select name="subcategory" id="c_subcategory" class="form-control modern-input"></select>
</div>

<div class="col-md-4">
<label>District *</label>
<select name="district" id="c_district" class="form-control modern-input" onchange="fetchTalukas()">></select>
</div>

<div class="col-md-3">
<label>Taluka *</label>
<select name="taluka" id="c_taluka" class="form-control modern-input" onchange="fetchAreas()"></select>
</div>

<div class="col-md-3">
<label>Area *</label>
<select name="area" id="c_area" class="form-control modern-input" onchange="fetchSdoNames()"></select>
</div>

{{-- <div class="col-md-3">
<label>SDO Name</label>
<select name="sdo_code" id="c_sdo_name" class="form-control modern-input">
    <option value="" disabled selected>{{__('messages.Select SDO Name')}}</option>
</select>
</div> --}}

{{-- <div class="col-md-3">
<label>Callback</label>
<select name="callback" class="form-control modern-input">
<option value="0">No</option>
<option value="1">Yes</option>
</select>
</div> --}}

{{-- <div class="col-md-3">
<label>Consumer Type</label>
<select name="consumer_type" class="form-control modern-input">
<option value="">Select</option>
<option value="1">VIP</option>
</select>
</div> --}}

<div class="col-md-3">
<label>Complaint From *</label>
<select name="complaint_from" class="form-control modern-input">
<option value="5">Email</option>
<option value="1">CCC Agent</option>
<option value="2">Facebook</option>
<option value="3">WhatsApp</option>
<option value="4">Twitter</option>
</select>
</div>

<div class="col-md-3" id="hideShow">
<label>Disposition</label>
<select name="disposition" id="disposition" class="form-control modern-input">
<option value="0" disabled selected>Select</option>
<option value="3">Resolved</option>
</select>
</div>

<div class="col-md-6">
<label>Address *</label>
<textarea name="location" class="form-control modern-input"></textarea>
</div>

<div class="col-md-6">
<label>Description *</label>
<textarea name="description" class="form-control modern-input"></textarea>
</div>

</div>

</div>

<h5 class="section-title">💬 Reply Message</h5>
<!-- ================= MESSAGE ================= -->
<div class="card shadow p-4 mt-4">
<textarea name="reply_message" class="form-control modern-input" rows="6">
Dear Consumer,

Your complaint has been acknowledged and we are working on it. We will update you shortly.

Best Regards,
Cyfuture Team
</textarea>
</div>

<!-- HIDDEN -->
<input type="hidden" name="complaint_source" value="1">
<input type="hidden" name="user_role_id" value="">
<input type="hidden" name="message_id" value="{{ $email->id }}">

<!-- SUBMIT -->
<div class="text-center mt-4">
<button type="submit" id="submitBtn" class="btn btn-success btn-modern">
    Save & Send Reply
</button>
</div>

</form>
</div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

  <script src="https://cyfcrm.cyfuture.cloud/vendor/jquery/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        // Place your existing JS functions here (fetchCategories, fetchTalukas, etc.)
           // Declare a global variable to store categories data
    
   let categoriesData = [];

// Fetch categories on page load
//Fetch city details on page load
window.onload = function() {
    fetchTypeofComplaint();
    //fetchCategories();
    fetchCityDetails();

};
function fetchTypeofComplaint() {
    fetch('/api/gettypeof_complaint?platform=crm')  // Replace with the URL for your Category API
        .then(response => response.json())
        .then(data => {
            categoriesData = data;  // Store categories data globally
            const typeofcomplaintSelect = document.getElementById("type_of_complaint");
            // Clear any existing options
            typeofcomplaintSelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select Type of Complaint')}}</option>';
            data.forEach(dataa => {
                
                const option = document.createElement("option");
                option.value = dataa.id;  // Use "name" as the value
                option.textContent = dataa.name;  // Display the "name" in the dropdown
                typeofcomplaintSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching Type of Complaint:', error);
        });
}
// Function to fetch categories from the API
function fetchCategories() {
    const typeofcomplaintName = document.getElementById("type_of_complaint").value;
    fetch('/api/getcomplaint_category?platform=crm&toc='+typeofcomplaintName)  // Replace with the URL for your Category API
        .then(response => response.json())
        .then(data => {
            categoriesData = data;  // Store categories data globally

            const categorySelect = document.getElementById("c_category");

            // Clear any existing options
            categorySelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select Category')}}</option>';

            // Populate category dropdown using category "name" as value
            data.forEach(category => {
                
                const option = document.createElement("option");
                option.value = category.name;  // Use "name" as the value
                option.textContent = category.name;  // Display the "name" in the dropdown
                categorySelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching categories:', error);
        });
}

// Function to fetch subcategories based on the selected category
function fetchSubcategories() {
    const categoryName = document.getElementById("c_category").value;
    const subcategorySelect = document.getElementById("c_subcategory");

    // Clear existing subcategories
    subcategorySelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select Subcategory')}}</option>';

    if (categoryName) {
        // Find the selected category from the categoriesData by name
        const selectedCategory = categoriesData.find(category => category.name === categoryName);
        
        if (selectedCategory) {
            const subcategories = selectedCategory.subcategories;

            // Populate subcategory dropdown with subcategories of the selected category
            subcategories.forEach(subcategory => {
                const option = document.createElement("option");
                option.value = subcategory.name;  // Use "name" as the value
                option.textContent = subcategory.name;  // Display the "name" in the dropdown
                subcategorySelect.appendChild(option);
            });
        }
    }
}
// Declare a global variable to store the city details fetched from the API
let cityDetails = {};


// Function to fetch city details (district, taluka, area) from the API
function fetchCityDetails(districtID = null) {
    let url = '/api/get_city_details';
    if (districtID) {
        url += `?districtID=${districtID}`; // Append ID as query param
    }
    fetch(url)
        .then(response => response.json())
        .then(data => {
            cityDetails = data;  // Store the city details data globally
            populateDistricts(); // Populate district dropdown
        })
        .catch(error => {
            console.error('Error fetching city details:', error);
        });
}

// Function to populate District dropdown dynamically
function populateDistricts() {
    const districtSelect = document.getElementById('c_district');
    districtSelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select District')}}</option>'; // Clear any existing options

    for (const district in cityDetails) {
        const option = document.createElement('option');
        option.value = district;  // Use district name as value
        option.textContent = district;  // Display district name in the dropdown
        districtSelect.appendChild(option);
    }
}

// Function to fetch and populate Talukas based on selected District
function fetchTalukas() {
    const district = document.getElementById('c_district').value;
    const talukaSelect = document.getElementById('c_taluka');
    
    // Clear previous talukas and areas
    talukaSelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select Taluka')}}</option>';
    document.getElementById('c_area').innerHTML = '<option value="" disabled selected>{{__('messages.Select Area')}}</option>';

    if (district && cityDetails[district]) {
        const talukas = cityDetails[district];
        // Populate Taluka dropdown with corresponding talukas
        for (const taluka in talukas) {
            const option = document.createElement('option');
            option.value = taluka;  // Use taluka name as value
            option.textContent = taluka;  // Display taluka name
            talukaSelect.appendChild(option);
        }
    }
}

// Function to fetch and populate Areas based on selected Taluka
function fetchAreas() {
    const district = document.getElementById('c_district').value;
    const taluka = document.getElementById('c_taluka').value;
    const areaSelect = document.getElementById('c_area');
    
    // Clear previous areas
    areaSelect.innerHTML = '<option value="" disabled selected>{{__('messages.Select Area')}}</option>';

    if (district && taluka && cityDetails[district] && cityDetails[district][taluka]) {
        const areas = cityDetails[district][taluka];
        // Populate Area dropdown with corresponding areas
        areas.forEach(area => {
            const option = document.createElement('option');
            option.value = area;  // Use area name as value
            option.textContent = area;  // Display area name
            areaSelect.appendChild(option);
        });
    }
}
function fetchSdoNames() {
        const areaId = document.getElementById("c_area").value;

        if (areaId) {
            fetch(`/api/get-sdo-names-by-area/${areaId}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    const sdoSelect = document.getElementById("c_sdo_name");
                    sdoSelect.innerHTML = '<option value="" disabled selected>Select SDO Name</option>';
                    
                    data.forEach(item => {
                        const option = document.createElement("option");
                        option.value = item.sdo_code;
                        option.text = item.sdo_name;
                        sdoSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error("Error fetching SDO names:", error);
                });
        }
    }

    $(document).ready(function() {
    $("#hideShow").hide();
});
function inputHide(e){
    if(e === '2'){
        $("#hideShow").show();
    }else{
        $("#hideShow").hide();
    }

}

function addCC(){
    let html = `
    <div class="d-flex mb-2">
        <input type="text" name="cc_email[]" class="form-control me-2">
        <button type="button" class="btn btn-primary btn-sm ml-2" onclick="this.parentElement.remove()">✖</button>
    </div>`;
    document.getElementById('ccContainer').insertAdjacentHTML('beforeend', html);
}

function addBCC(){
    let html = `
    <div class="d-flex mb-2">
        <input type="text" name="bcc_email[]" class="form-control me-2">
        <button type="button" class="btn btn-primary btn-sm ml-2 text-white" onclick="this.parentElement.remove()">✖</button>
    </div>`;
    document.getElementById('bccContainer').insertAdjacentHTML('beforeend', html);
}

document.getElementById('replyForm').addEventListener('submit', function(e){
    e.preventDefault();
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerText = "Processing...";

    let formData = new FormData(this);

    fetch('/email/send-reply', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(async res => {
        let data = await res.json();

        //  VALIDATION ERROR (422)
        if (res.status === 422) {

            if(data.errors){

                // Clear previous toastr (optional)
                toastr.clear();

                // Loop through all fields
                Object.keys(data.errors).forEach(field => {

                    data.errors[field].forEach(message => {

                        //  SHOW EACH ERROR
                        toastr.error(message);

                    });

                });

            } else {
                toastr.error("Validation failed");
            }
            submitBtn.disabled = false;
            submitBtn.innerText = "Save & Send Reply";
            return;
        }

        //  SUCCESS
        if(data.success){
            toastr.success(data.complain_no + " registered successfully. Reply sent to consumer.");

            setTimeout(() => {
                window.location.href = "{{ route('emailmessage') }}";
            }, 1500);
        }
        else{
            toastr.error(data.message || "Something went wrong");
            submitBtn.disabled = false;
            submitBtn.innerText = "Save & Send Reply";
        }

    })
    .catch(err => {
        console.error(err);
        toastr.error("Server error.dekh lo bhai:)");
        submitBtn.disabled = false;
        submitBtn.innerText = "Save & Send Reply";
    });

});
    </script>

@endsection
