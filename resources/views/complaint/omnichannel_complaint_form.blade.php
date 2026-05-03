<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cyfuture OmniChannel CRM - Ticket Creation</title>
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
        <h1>Cyfuture OmniChannel CRM - Ticket Creation</h1>
    </header>

    <main>
        <form id="RegisterComplaint">
                                <div class="row mt-4">
                                <input type="hidden" name="complaint_source" value="1">
                                <input type="hidden" name="user_role_id" value="{{$role_id}}">
                                <!-- Grievances & Complaints Dropdown -->
                                <div class="col-md-4">
                                    <label>{{__('messages.Select Type')}}(<span style="color:red;">*</span>)</label>
                                    <select name="c_type" id="c_type" onchange="inputHide(this.value)">
                                        <option value="" disabled selected>{{__('messages.Select Type')}} </option>
                                        <option value="1">Grievance</option>
                                        <option value="2">Enquiry</option>
                                    </select>
                                </div><!-- col-md-6 -->
                                    <div class="col-md-4">
                                        <label>{{__('messages.Consumer Number')}} </label>
                                        <input placeholder="{{__('messages.Consumer Number')}}" type="text" name="c_no" id="c_no">
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-4">
                                        <label>{{__('messages.Consumer Name')}} (<span style="color:red;">*</span>)</label>
                                        <input placeholder="{{__('messages.Consumer Name')}}" type="text" name="c_name" id="c_name">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-4">
                                        <label>{{__('messages.Contact No')}} (<span style="color:red;">*</span>)</label>
                                        <input placeholder="{{__('messages.Contact No')}}" type="text" name="c_contact" id="c_contact">
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-4">
                                        <label>{{__('messages.Email ID')}}</label>
                                        <input placeholder="{{__('messages.Email ID')}}" type="text" name="c_email" id="c_email">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-4">
                                        <label>{{__('messages.Type of Complaint')}} (<span style="color:red;">*</span>)</label>
                                        <select name="type_of_complaint" id="type_of_complaint" onchange="fetchCategories()">
                                            <option value="" disabled selected>{{__('messages.Select Type of Complaint')}}</option>
                                            <!-- Categories will be populated dynamically here -->
                                        </select>
                                    </div>
                                    <!-- <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="c_tariff" id="c_tariff">
                                    </div> -->
                                    <!-- col-md-6 -->
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>{{__('messages.Category')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_category" id="c_category" onchange="fetchSubcategories()">
                                                <option value="" disabled selected>{{__('messages.Select Category')}}</option>
                                                <!-- Categories will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->
                                        <div class="col-md-4">
                                            <label>{{__('messages.SubCategory')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_subcategory" id="c_subcategory">
                                                <option value="" disabled selected>{{__('messages.Select Subcategory')}}</option>
                                                <!-- Subcategories will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->
                                        
                                        <div class="col-md-3">
                                            <label>{{ __('messages.Select Priority') }}</label>
                                                <select name="c_priority" id="c_priority">
                                                    <option value="" disabled selected>{{ __('messages.Select Priority') }}</option>
                                                    @foreach($priorities as $priority)
                                                        <option value="{{ $priority->id }}" @selected($priority->value == 'Moderate')>{{ $priority->value }}</option>
                                                    @endforeach
                                                </select>
                                        </div><!-- col-md-4 -->
                                        <div class="col-md-3">
                                        <label>{{__('messages.Consumer Type')}}</label>
                                        <select name="consumer_type" id="consumer_type">
                                            <option value="" disabled selected>{{__('messages.Consumer Type')}} </option>
                                            <!-- <option value="2">Notorious</option> -->
                                            <option value="1">VIP</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>{{__('messages.Complaint From')}}(<span style="color:red;">*</span>)</label>
                                        <select name="complaint_from" id="complaint_from">
                                            <option value="">Select Type</option>
                                            <option value="1">CCC Agent</option>
                                            <option value="5">Email</option>
                                            <option value="2">Facebook</option>
                                            <option value="3">WhatsApp</option>
                                            <option value="4">Twitter</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3" id="hideShow">
                                            <label>{{__('messages.Select Disposition')}} </label>
                                            <select name="disposition" id="disposition">
                                                <option value="0" disabled selected>{{__('messages.Select Type')}} </option>
                                                <option value="3">Resolved</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="row">
                                    <!-- Select disposition --->
                                    </div><!-- col-md-6 -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>{{__('messages.Address')}} (<span style="color:red;">*</span>)</label>
                                            <textarea placeholder="{{ __('messages.Address') }}" name="c_address" id="c_address"></textarea>
                                        </div><!-- col-md-12 -->
                                        <div class="col-md-6">
                                            <label>{{__('messages.Complaint Description')}} (<span style="color:red;">*</span>)</label>
                                            <textarea placeholder="{{ __('messages.Complaint Description') }}" name="c_description" id="c_description"></textarea>
                                        </div><!-- col-md-12 -->
                                    <div class="col-md-12 text-center">
                                    <button type="submit" id="submitBtn" class="submitbtn">
                                        <span id="btnText">{{__('messages.Submit')}}</span>
                                        <span id="btnLoader" class=""></span>
                                    </button>
                                    </div>
                                </div><!-- row -->
                            </form>
    </main>

    {{-- <footer>
        &copy; <?php echo date("Y"); ?> Cyfuture CRM. All rights reserved.
    </footer> --}}

    <script src="https://cyfcrm.cyfuture.cloud/vendor/jquery/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
   let categoriesData = [];

// Fetch categories on page load
window.onload = function() {
    fetchTypeofComplaint();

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

document.getElementById("RegisterComplaint").addEventListener("submit", function (e) {
    e.preventDefault();

    // Collect form data
    const form = document.getElementById("RegisterComplaint");
    var complaintSource = $('input[name="complaint_source"]').val();
    var user_role_id = $('input[name="user_role_id"]').val();
    var smart_meter_status = $('input[name="smart_meter_status"]').val();
    var smart_meter_no = $('input[name="smart_meter_no"]').val();
    let formData = new FormData(this);

    
    // Create a new object to store mapped data
    let mappedData = {
        category: formData.get('c_category'),
        subcategory: formData.get('c_subcategory'),
        complainant_name: formData.get('c_name'),
        mobile_no: formData.get('c_contact'),
        location: formData.get('c_address'),
        email: formData.get('c_email'),
        consumer_no: formData.get('c_no'),
        description: formData.get('c_description'),
        complaint_source: complaintSource,
        is_grievance:formData.get('c_type'),
        disposition:formData.get('disposition'),
        user_role_id:user_role_id,
        smart_meter_status:smart_meter_status,
        smart_meter_no:smart_meter_no,
        complaint_priority:formData.get('c_priority'),
        consumer_type:formData.get('consumer_type'),
        sdo_code:formData.get('c_sdo_name'),
        type_of_complaint:formData.get('type_of_complaint'),
        complaint_from: formData.get('complaint_from'),
    };

    // console.log(mappedData);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    document.getElementById('btnText').textContent = "Submitting...";
    document.getElementById('btnLoader').classList.remove('hidden');
    document.getElementById('submitBtn').disabled = true;
    // Send the data to your API using fetch
    fetch('/api/register_complaint_crm', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(mappedData),
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('btnText').textContent = "Submit";
        document.getElementById('btnLoader').classList.add('hidden');
        document.getElementById('submitBtn').disabled = false;
        //form.reset();
        if (data.success) {
            document.getElementById("RegisterComplaint").reset();
            $("#complaintCreateloader").hide();
            alert(data.message); // Display the success message with the complaint number
             // Wait 1 sec then close popup
            setTimeout(function () {

                // Call parent function to close modal
                if (window.parent && window.parent.closeTicketPopup) {
                    window.parent.closeTicketPopup();
                }

            }, 1000);
        } else {
            var index = 0;
            $.each(data.errors, function(key, value) {
                toastr.error(value, 'Error')
            });
        }
    })
    .catch(error => {
        document.getElementById('btnText').textContent = "Submit";
        document.getElementById('btnLoader').classList.add('hidden');
        document.getElementById('submitBtn').disabled = false;
        console.error('Error:', error);
    });
});
    </script>

<script>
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
</script>
</body>
</html>