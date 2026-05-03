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
        <form id="RegisterComplaint">
            
             <input type="hidden" name="user_role_id" value="999999">
             <input type="hidden" name="complaint_source" value="1">
            {{-- 
            <input type="hidden" name="smart_meter_status" id="smart_meter_status">
            <input type="hidden" name="smart_meter_no" id="smart_meter_no"> --}}

            <div class="row">
                <div class="col-md-4">
                    <label>{{__('messages.Select Type')}}</label>
                    <select name="c_type" id="c_type" onchange="inputHide(this.value)">
                        <option value="" disabled selected>{{__('messages.Select Type')}} </option>
                        <option value="1">Grievance</option>
                        {{-- <option value="2">Enquiry</option> --}}
                    </select>
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Consumer Number')}} <span style="color:red;">*</span> </label>
                    <input placeholder="{{__('messages.Consumer Number')}}" type="text" name="c_no" id="c_no">
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Consumer Name')}} <span style="color:red;">*</span></label>
                    <input placeholder="{{__('messages.Consumer Name')}}" type="text" name="c_name" id="c_name">
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Contact No')}} <span style="color:red;">*</span></label>
                    <input placeholder="{{__('messages.Contact No')}}" type="text" name="c_contact" id="c_contact">
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Email ID')}}</label>
                    <input placeholder="{{__('messages.Email ID')}}" type="text" name="c_email" id="c_email">
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Type of Complaint')}} <span style="color:red;">*</span></label>
                    <select name="type_of_complaint" id="type_of_complaint" onchange="fetchCategories()">
                        <option value="" disabled selected>{{__('messages.Select Type of Complaint')}}</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.Category')}} <span style="color:red;">*</span></label>
                    <select name="c_category" id="c_category" onchange="fetchSubcategories()">
                        <option value="" disabled selected>{{__('messages.Select Category')}}</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.SubCategory')}} <span style="color:red;">*</span></label>
                    <select name="c_subcategory" id="c_subcategory">
                        <option value="" disabled selected>{{__('messages.Select Subcategory')}}</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>{{__('messages.District')}} <span style="color:red;">*</span></label>
                    <select name="c_district" id="c_district" onchange="fetchTalukas()">
                        <option value="" disabled selected>{{__('messages.Select District')}}</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>{{__('messages.Taluka')}} <span style="color:red;">*</span></label>
                    <select name="c_taluka" id="c_taluka" onchange="fetchAreas()">
                        <option value="" disabled selected>{{__('messages.Select Taluka')}}</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>{{__('messages.Area')}} <span style="color:red;">*</span></label>
                    <select name="c_area" id="c_area" onchange="fetchSdoNames()">
                        <option value="" disabled selected>{{__('messages.Select Area')}}</option>
                    </select>
                </div>

                {{-- <div class="col-md-3" id="sdo_name_field">
                    <label>{{__('messages.SDO Name')}} </label>
                    <select name="c_sdo_name" id="c_sdo_name">
                        <option value="" disabled selected>{{__('messages.Select SDO Name')}}</option>
                    </select>
                </div> --}}

                {{-- <div class="col-md-3">
                    <label>Callback</label>
                    <select name="callback" id="callback">
                        <option value="1">Yes</option>
                        <option value="0" selected>No</option>
                    </select>
                </div> --}}

                {{-- <div class="col-md-3">
                    <label>{{ __('messages.Select Priority') }}</label>
                    <select name="c_priority" id="c_priority">
                        <option value="" disabled selected>{{ __('messages.Select Priority') }}</option>
                        @foreach($priorities as $priority)
                            <option value="{{ $priority->id }}" @selected($priority->value == 'Moderate')>{{ $priority->value }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- <div class="col-md-3">
                    <label>{{__('messages.Consumer Type')}}</label>
                    <select name="consumer_type" id="consumer_type">
                        <option value="" disabled selected>{{__('messages.Consumer Type')}} </option>
                        <option value="1">VIP</option>
                    </select>
                </div> --}}

                <div class="col-md-3">
                    <label>{{__('messages.Complaint From')}} <span style="color:red;">*</span></label>
                    <select name="complaint_from" id="complaint_from">
                        <option value="">Select Type</option>
                        <option value="1">CCC Agent</option>
                        <option value="5">Email</option>
                        <option value="2">Facebook</option>
                        <option value="3">WhatsApp</option>
                        <option value="4">Twitter</option>
                    </select>
                </div>

                {{-- <div class="col-md-3" id="hideShow">
                    <label>{{__('messages.Select Disposition')}} </label>
                    <select name="disposition" id="disposition">
                        <option value="0" disabled selected>{{__('messages.Select Type')}} </option>
                        <option value="3">Resolved</option>
                    </select>
                </div> --}}
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label>{{__('messages.Address')}} <span style="color:red;">*</span></label>
                    <textarea placeholder="{{ __('messages.Address') }}" name="c_address" id="c_address"></textarea>
                </div>
                <div class="col-md-6">
                    <label>{{__('messages.Complaint Description')}} <span style="color:red;">*</span></label>
                    <textarea placeholder="{{ __('messages.Complaint Description') }}" name="c_description" id="c_description"></textarea>
                </div>
            </div>

            <div class="col-md-12 text-center">
                <button type="submit" id="submitBtn" class="submitbtn">
                    <span id="btnText">{{__('messages.Submit')}}</span>
                    {{-- <span id="btnLoader" class="loader hidden"></span> --}}
                </button>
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

document.getElementById("RegisterComplaint").addEventListener("submit", function (e) {
    e.preventDefault();

    const form = this;
    const btnSubmit = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    // const btnLoader = document.querySelector('.loader'); // Matches the class in your style
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // UI Loading State
    // btnSubmit.disabled = true;
    // btnText.textContent = "Processing...";
    // if(btnLoader) btnLoader.classList.remove('hidden');

    let formData = new FormData(form);
    
    // Mapping exactly to what your Controller expects
    let mappedData = {
        is_grievance: formData.get('c_type'),
        type_of_complaint: formData.get('type_of_complaint'),
        category: formData.get('c_category'),
        subcategory: formData.get('c_subcategory'),
        district: formData.get('c_district'),
        taluka: formData.get('c_taluka'),
        area: formData.get('c_area'),
        complainant_name: formData.get('c_name'),
        mobile_no: formData.get('c_contact'),
        location: formData.get('c_address'), // Address field
        email: formData.get('c_email'),
        consumer_no: formData.get('c_no'),
        description: formData.get('c_description'),
        complaint_source: formData.get('complaint_source'),
        user_role_id: formData.get('user_role_id'),
        complaint_from: formData.get('complaint_from')
    };

    fetch('/api/register_complaint_by_consumer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify(mappedData),
    })
    .then(response => response.json().then(data => ({ status: response.status, data })))
    .then(({ status, data }) => {
        if (data.success) {
            // toastr.success(data.message, 'Success');
            alert(data.message, 'Success');
            form.reset();
            // setTimeout(() => {
            //     window.location.href = "{{ route('login') }}";
            // }, 2000);
            window.location.href = "{{ route('login') }}";
        } else {
            // Reset Button State
            // btnSubmit.disabled = false;
            // btnText.textContent = "Submit";
            // if(btnLoader) btnLoader.classList.add('hidden');

            // Handle Validation Errors from Laravel
            if (data.errors) {
                // Loop through each field's error array and display them
                console.log(data.errors);
                // alert(data.errors[0]);
                // Object.keys(data.errors).forEach(field => {
                //     data.errors[field].forEach(errorMessage => {
                //         // toastr.error(errorMessage, 'Validation Error');
                //         alert(errorMessage[0], 'Validation Error');
                        
                //     });
                // });

                if (data.errors) {
                const firstField = Object.keys(data.errors)[0];
                const firstMessage = data.errors[firstField][0];
                alert(firstMessage); 
                    } else {
                        alert(data.message || 'Something went wrong');
                    }
            } else {
                // toastr.error(data.message || 'Registration failed', 'Error');
                alert(data.message || 'Registration failed', 'Error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // toastr.error('Internal Server Error. Please try again.', 'Error');
        alert('Internal Server Error. Please try again.', 'Error');
        btnSubmit.disabled = false;
        btnText.textContent = "Submit";
        // if(btnLoader) btnLoader.classList.add('hidden');
    });
});
    </script>
</body>
</html>