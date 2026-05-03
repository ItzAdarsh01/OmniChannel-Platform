<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cyfuture CRM - Consumer Register Complaint</title>
    <style>
        :root {
            --primary-color: #4a90e2;
            --primary-hover: #357bd8;
            --bg-color: #f4f7f9;
            --text-dark: #333;
            --text-light: #555;
            --white: #ffffff;
            --border-color: #ccc;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-dark);
            padding-bottom: 60px; /* Space for footer */
        }

        header {
            background-color: #007BFF;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 25px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        /* Form Grid System */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .col-md-3, .col-md-4, .col-md-6, .col-md-12 {
            padding: 10px;
            box-sizing: border-box;
        }

        .col-md-3 { width: 25%; }
        .col-md-4 { width: 33.33%; }
        .col-md-6 { width: 50%; }
        .col-md-12 { width: 100%; }

        @media (max-width: 768px) {
            .col-md-3, .col-md-4, .col-md-6 { width: 100%; }
        }

        /* Inputs & Labels */
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-light);
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            outline: none;
            transition: all 0.3s;
            box-sizing: border-box;
            background-color: #fafafa;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        /* Button Styling */
        .submitbtn {
            background-color: var(--primary-color);
            color: #fff;
            padding: 14px 40px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.2);
        }

        .submitbtn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(74, 144, 226, 0.3);
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 13px;
        }

        .hidden { display: none; }

        /* Loader Animation */
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            animation: spin 1s linear infinite;
            display: inline-block;
            vertical-align: middle;
            margin-left: 8px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <header>
        <h1>Cyfuture CRM - Consumer Register Complaint</h1>
    </header>

    <main>
         <form id="replyForm">

        @csrf

        <!-- EMAIL UI -->
        <div class="card p-3 mb-3">
            <div class="row">

                <div class="col-md-12 mb-2">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control"
                        value="COMPLAINT ACKNOWLEDGEMENT BY DGVCL" readonly>
                </div>

                <div class="col-md-4">
                    <label>To</label>
                    <input type="text" name="to_email" class="form-control"
                        value="{{ $email->customer_ref }}">
                </div>

                <div class="col-md-4">
                    <label>CC</label>
                    <input type="text" name="cc_email" class="form-control"
                        value="{{ $email->customer_ref }}">
                </div>

                <div class="col-md-4">
                    <label>BCC</label>
                    <input type="text" name="bcc_email" class="form-control"
                        placeholder="Add BCC emails">
                </div>

            </div>
        </div>

        <!-- HIDDEN -->
        <input type="hidden" name="complaint_source" value="1">
        <input type="hidden" name="user_role_id" value="999999">

        <!-- YOUR SAME FORM -->
        <div class="card p-3">

            <div class="row">

                <div class="col-md-4">
                    <label>Consumer Number</label>
                    <input type="text" name="consumer_no" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Consumer Name</label>
                    <input type="text" name="complainant_name" class="form-control"
                        value="{{ $email->from_name }}">
                </div>

                <div class="col-md-4">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control"
                        value="{{ $email->customer_ref }}">
                </div>

                <div class="col-md-4">
                    <label>Mobile</label>
                    <input type="text" name="mobile_no" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Complaint Type</label>
                    <select name="type_of_complaint" class="form-control"></select>
                </div>

                <div class="col-md-4">
                    <label>Category</label>
                    <select name="category" class="form-control"></select>
                </div>

            </div>

            <!-- MESSAGE -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <label>Reply Message</label>
                    <textarea name="reply_message" class="form-control" rows="6">
Dear Consumer,

Your complaint has been acknowledged and we are working on it. We will update you shortly.

Best Regards,
Cyfuture Team
                    </textarea>
                </div>
            </div>

            <!-- SUBMIT -->
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-success">
                    Save & Send Reply
                </button>
            </div>

        </div>

    </form>

    </main>

    <footer>
        &copy; <?php echo date("Y"); ?> Cyfuture CRM. All rights reserved.
    </footer>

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

document.getElementById('replyForm').addEventListener('submit', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch('/complaint-register-crm', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if(res.success){
            alert("Complaint registered & reply sent");
            window.location.href = "/dashboard/email";
        }else{
            alert(res.message);
        }
    });
});
    </script>
</body>
</html>