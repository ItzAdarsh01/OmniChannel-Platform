@extends('main')

@section('dynamic_page')
<style>
    .rating-box {
  width: 250px;
  border: 2px solid #999;
  border-radius: 10px;
  padding: 15px;
  font-family: Arial, sans-serif;
}

.rating-box h3 {
  margin-top: 0;
  text-align: center;
  font-size: 16px;
}

.rating-row {
  display: flex;
  align-items: center;
  margin: 5px 0;
}

.rating-row span {
  width: 35px;
  font-size: 14px;
}

.bar {
  height: 12px;
  background-color: gray;
  border-radius: 5px;
  margin-left: 10px;
}

.rating-row-link {
    text-decoration: none;
    color: inherit;
  }
    .rating-5 .bar { background-color: #4caf50; } /* Green */
    .rating-4 .bar { background-color: #2196f3; } /* Blue */
    .rating-3 .bar { background-color: #ff9800; } /* Orange */
    .rating-2 .bar { background-color: #e5bc50; } /* Red */
    .rating-1 .bar { background-color: #f44336; } /* Purple */
    .rating-5 { color: #4caf50; } /* Green */
    .rating-4 { color: #2196f3; } /* Blue */
    .rating-3 { color: #ff9800; } /* Orange */
    .rating-2 { color: #e5bc50; } /* Red */
    .rating-1 { color: #f44336; } /* Purple */
    .loader-overlay {
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.6);
        z-index: 10;
    }
    /* 🔥 Square Compact Cards */
.square-card {
    width: 90px;
    height: 90px;
    perspective: 1000px;
}

.flip-card-small .flip-inner {
    width: 100%;
    height: 100%;
    position: relative;
    transition: transform 0.6s;
    transform-style: preserve-3d;
}

.flip-card-small.flip .flip-inner {
    transform: rotateY(180deg);
}

.square-card .front,
.square-card .back {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 10px; /* square with soft corners */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    backface-visibility: hidden;
    color: #fff;
}

/* FRONT */
.square-card .front i {
    font-size: 18px;
    margin-bottom: 3px;
}

.square-card .count {
    font-size: 18px;
    font-weight: bold;
}

.square-card small {
    font-size: 11px;
    opacity: 0.8;
}

/* BACK */
.square-card .back {
    transform: rotateY(180deg);
}
</style>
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
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

            <h1 class="h3 mb-0 text-gray-800">{{__('messages.dashboard')}}</h1>

            <!--  Circular Cards -->
{{-- <div class="d-flex align-items-center" style="gap: 15px;">

            <!-- Facebook -->
            <div class="square-card flip-card-small">
                <div class="flip-inner">

                    <div class="front bg-primary">
                        <i class="fab fa-facebook"></i>
                        <div class="count">{{ $facebookCount }}</div>
                        <small>FB</small>
                    </div>

                    <div class="back bg-dark">
                        <small>Unattended</small>
                        <div class="count">{{ $facebookCount }}</div>
                    </div>

                </div>
            </div>

            <!-- WhatsApp -->
            <div class="square-card flip-card-small">
                <div class="flip-inner">

                    <div class="front bg-success">
                        <i class="fab fa-whatsapp"></i>
                        <div class="count">{{ $whatsappCount }}</div>
                        <small>WA</small>
                    </div>

                    <div class="back bg-dark">
                        <small>Unattended</small>
                        <div class="count">{{ $whatsappCount }}</div>
                    </div>

                </div>
            </div>

        </div> --}}

        </div>

            <!-- Content Row -->
            <form id="formSubmit">
                <div class="row">
                    <!-- From Date and To Date -->
                    <div class="col-md-3 mb-3">
                        <label for="from_date">{{ __('messages.From Date') }}</label>
                        <input type="date" name="from_date" class="form-control" id="from_date" value="{{ request()->get('from_date') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="to_date">{{ __('messages.To Date') }}</label>
                        <input type="date" name="to_date" class="form-control" id="to_date" value="{{ request()->get('to_date') }}">
                    </div>
                    <!-- DGVCL -->
                    <div class="col-md-3 mb-3">
                        <label for="dgvcl">Office</label>
                        <div class="form-control" readonly>Office</div>
                        <input type="hidden" id="honame" value="" />
                    </div>
                    <!-- Circle -->
                    <div class="col-md-3 mb-3">
                        <label for="circle">{{ __('messages.Circle') }}</label>
                        <select name="coname" id="coname" class="form-control">
                            <option value="">{{ __('messages.Select Circle') }}</option>
                            <!-- Loop for options -->
                        </select>
                    </div>
                </div>
                <div class="row">
                    <!-- Division -->
                    <div class="col-md-3 mb-3">
                        <label for="division">{{ __('messages.Division') }}</label>
                        <select name="doname" id="doname" class="form-control">
                            <option value="">{{ __('messages.Select Division') }}</option>
                            <!-- Loop for options -->
                        </select>
                    </div>
                    <!-- Sub-Division -->
                    <div class="col-md-3 mb-3">
                        <label for="sub_division">{{ __('messages.Sub-Division') }}</label>
                        <select name="sdoname" id="sdoname" class="form-control">
                            <option value="">{{ __('messages.Select Sub-Division') }}</option>
                            <!-- Loop for options -->
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>{{__('messages.Type of Complaint')}} (<span style="color:red;">*</span>)</label>
                        <select name="type_of_complaint" id="type_of_complaint" class="form-control" onchange="fetchCategories()">
                            <option value="" disabled selected>{{__('messages.Select Type of Complaint')}}</option>
                            <!-- Categories will be populated dynamically here -->
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="complaint_category">{{ __('messages.Complaint Category') }}</label>
                        <select name="complaint_category" id="complaint_category" class="form-control"  onchange="fetchSubcategories()">
                            <option value="">{{ __('messages.Select Category') }}</option>
                            <!-- Loop for options -->
                        </select>
                    </div>
                </div>
                <div class="row">
                    <!-- Complaint Subcategory -->
                    <div class="col-md-3 mb-3">
                        <label for="complaint_subcategory">{{ __('messages.Complaint Subcategory') }}</label>
                        <select name="complaint_subcategory" id="complaint_subcategory" class="form-control">
                            <option value="">{{ __('messages.Select Subcategory') }}</option>
                            <!-- Loop for options -->
                        </select>
                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end gap-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> {{ __('messages.Go') }}
                        </button>
                        <button type="button" class="btn btn-danger" onclick="resetFilters()" style="margin-left: 12px;">
                            <i class="fa fa-window-restore"></i> {{ __('messages.Reset') }}
                        </button>
                    </div>
                </div>
            </form>
            <!-- Content Row -->
            <div class="row"> 
                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-success shadow h-100 py-2" style="cursor: pointer;" onclick="redirectToComplaintList('All')">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{ __('messages.Complain Register') }}
                                        <!-- <span style="font-size: 12px; color: #666;">(BY: CRM, Mobile, Web Support)</span> -->
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="complainRegister"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-warning shadow h-100 py-2" style="cursor: pointer;" onclick="redirectToComplaintList('Pending To Assign')">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Pending To Assign')}}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="pendingToAssign"></span>
                                    </div>
                                    <!-- <div class="h5 mb-0 font-weight-bold" id="pendingToAssign"></div> -->
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-comments fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-primary shadow h-100 py-2" style="cursor: pointer;" onclick="redirectToComplaintList('Assign')">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Pending To Resolve')}}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="complainAssign"></span>
                                    </div>
                                    <!-- <div class="h5 mb-0 font-weight-bold" id="complainAssign"></div> -->
                                </div>
                                <div class="col-auto" >
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-success shadow h-60 py-2 mb-3" style="cursor: pointer;" onclick="redirectToComplaintList('Complain Resolved')">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xl font-weight-bold mb-1">
                        {{__('messages.Pending To Close')}}
                    </div>
                    <div class="h5 mb-0 font-weight-bold position-relative">
                        <div class="complain-loader loader-overlay d-none">
                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <span class="complain-count" id="complainResolved"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-primary shadow h-60 py-2" style="cursor: pointer;" onclick="redirectToComplaintList('Callback Required')">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xl font-weight-bold mb-1">
                        Callback Required
                    </div>
                    <div class="h5 mb-0 font-weight-bold position-relative">
                        <div class="complain-loader loader-overlay d-none">
                            <div class="spinner-border text-primary spinner-border-sm" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <span class="complain-count" id="callbackRequiredCount"></span>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-headset fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-success shadow h-60 py-2" style="cursor: pointer;" onclick="redirectToComplaintList('Complain Closed')">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Complain Closed')}}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="complainClosed"></span>
                                    </div>
                                    <!-- <div class="h5 mb-0 font-weight-bold" id="complainClosed"></div> -->
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="rating-box col-xl-4 col-md-6 mb-4">
                    <h3>{{ __('messages.Feedback Review(Rating)') }}</h3>
                  
                    @foreach ([5, 4, 3, 2, 1] as $star)
                        <a href="javascript:void(0)" onclick="redirectToRatingList({{ $star }})">
                            <div class="row" style="margin-bottom: 10px;margin-right: 20px;">
                                <div class="col-md-2 text-right" style="font-weight: bold; color: {{ $star == 5 ? '#4CAF50' : ($star == 4 ? '#2196F3' : ($star == 3 ? '#FF9800' : ($star == 2 ? '#FFC107' : '#F44336')))}};">
                                    {{ $star }} ★
                                </div>
                                <div class="col-md-8">
                                    <div class="progress" style="height: 15px;">
                                        <div class="progress-bar rating-bar-{{ $star }}" style="width: 0%; height: 100%;">
                                            <!-- Bar will fill via AJAX -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <span class="rating-percent-{{ $star }}">(0.0%)</span>
                                </div>
                            </div>
                        </a>
                    @endforeach

                  </div>
                  <!-- <div class="col-xl-12 col-md-12 mb-4">
                    <div class="card border-info shadow h-100 py-2">
                        <div class="card-body">
                            <h4 class="text-info font-weight-bold mb-3"><center>Type of Complaints %wise</center></h4>
                            <div id="complaintTypeBreakdown"></div>
                        </div>
                    </div>
                </div> -->
            </div>
            <!-- Content Row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

@endsection

@section('scripts')
    {{-- Flatpickr CSS & JS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @if(Auth::check() && Auth::user()->role_id == 4)
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const testPopup = window.open("", "", "width=100,height=100");

            if (!testPopup || testPopup.closed || typeof testPopup.closed == "undefined") {
                // Pop-up blocked
                testPopupBlockedModal();
            } else {
                testPopup.close();
            }
        });

        function testPopupBlockedModal() {
            const html = `
                <div id="popup-warning" style="
                    position: fixed;
                    top: 20%;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 400px;
                    background: #fff;
                    padding: 25px;
                    border-radius: 12px;
                    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
                    z-index: 9999;
                    font-family: 'Segoe UI', sans-serif;
                    animation: fadeIn 0.3s ease-in-out;
                ">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h4 style="color: #d9534f; margin: 0;">⚠️ Pop-ups Blocked</h4>
                        <button onclick="document.getElementById('popup-warning').remove()" style="
                            background: transparent;
                            border: none;
                            font-size: 20px;
                            line-height: 20px;
                            color: #aaa;
                            cursor: pointer;
                        ">&times;</button>
                    </div>
                    <hr>
                    <p>This application needs to open pop-ups (e.g., reports, downloads, etc.).</p>
                    <p><strong>Please allow pop-ups</strong> for this site from your browser settings:</p>
                    <ul style="padding-left: 20px;">
                        <li>Go to <b>Site settings</b></li>
                        <li>Click on <b>Privacy and Security<b></li>
                        <li>Set <b>Pop-ups and redirects</b> → <code>Allow</code></li>
                    </ul>
                    <div style="text-align: right; margin-top: 15px;">
                        <button onclick="document.getElementById('popup-warning').remove()" style="
                            padding: 8px 14px;
                            background-color: #007bff;
                            color: white;
                            border: none;
                            border-radius: 5px;
                            cursor: pointer;
                        ">Got it</button>
                    </div>
                </div>

                <style>
                @keyframes fadeIn {
                    from { opacity: 0; transform: translate(-50%, -10%); }
                    to { opacity: 1; transform: translate(-50%, 0); }
                }
                </style>
            `;

            document.body.insertAdjacentHTML("beforeend", html);
        }
</script>
@endif
    <script>
        flatpickr("#from_date", {
            dateFormat: "d/m/Y",
            defaultDate: "{{ request()->get('from_date') }}"
        });

        flatpickr("#to_date", {
            dateFormat: "d/m/Y",
            defaultDate: "{{ request()->get('to_date') }}"
        });
    </script>

    <script>
            $(document).ready(function() {
                // Automatically load CO Names on page load using fixed HO code (1)
                let hoCode = $('#honame').val(); // This will be 1

                
                    $('#coname').empty().append('<option value="">{{__('messages.Select Circle')}}</option>');
                    $.get("/api/get-co-names/", function(data) {
                        $.each(data, function(co_code, co_name) {
                            $('#coname').append(`<option value="${co_code}">${co_name}</option>`);
                        });
                    });
               
            });

        // Load DO Names on CO selection
        $('#coname').change(function(){
            $('#doname').empty().append('<option value="">{{__('messages.Select DO Name')}}</option>');
            $.get("/api/get-do-names/" + $(this).val(), function(data){
                $.each(data, function(do_code, do_name) {
            // Append an option with do_code as value and do_name as the displayed text
            $('#doname').append(`<option value="${do_code}">${do_name}</option>`);
        });
            });
        });

        // Load SDO Names on DO selection
        $('#doname').change(function(){
            $('#sdoname').empty().append('<option value="">{{__('messages.Select SDO Name')}}</option>');
            let co_code = $('#coname').val(); // Get selected CO
            let do_code = $(this).val();      // Get selected DO

            if (co_code && do_code) {
                $.get(`/api/get-sdo-names/${co_code}/${do_code}`, function(data) {
                    $.each(data, function(sdo_code, sdo_name) {
                        $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
                    });
                });
            }
        });

        // Load Districts on SDO selection
        $('#sdoname').change(function(){
            $('#district').empty().append('<option value="">{{__('messages.Select District')}}</option>');
            $.get("/api/get-districts/" + $(this).val(), function(data){
                $('#district').append($.map(data, function(name){ return `<option value="${name}">${name}</option>`; }));
            });
        });

        let categoriesData = [];
        window.onload = function() {
            //fetchCategories();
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
function fetchCategories() {
    const typeofcomplaintName = document.getElementById("type_of_complaint").value;
    fetch('/api/getcomplaint_category?platform=crm&toc='+typeofcomplaintName)  
        .then(response => response.json())
        .then(data => {
            categoriesData = data;  // Store categories data globally

            const categorySelect = document.getElementById("complaint_category");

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
    const categoryName = document.getElementById("complaint_category").value;
    const subcategorySelect = document.getElementById("complaint_subcategory");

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
function showCardLoader(targetSpanId, show = true) {
    const container = document.getElementById(targetSpanId).closest('.position-relative');
    const loader = container.querySelector('.complain-loader');
    if (show) {
        loader.classList.remove('d-none');
    } else {
        loader.classList.add('d-none');
    }
}
$(document).ready(function() {
    $('#formSubmit').trigger('submit');
});
$('#formSubmit').on('submit', function(e) {
    e.preventDefault();
    showCardLoader('complainClosed', true);
    $.ajax({
        url: '/api/filtercomplaints',
        method: "GET",
        data: $(this).serialize(),
        success: function(response) {
            // console.log(data);
            // Update all cards with response data
            $('#complainRegister').text(response.total_complaints);
            $('#complainAssign').text(response.complaints_assigned);
            $('#pendingToAssign').text(response.complaints_pending_to_assign);
            $('#complainResolved').text(response.complaints_resolved);
            $('#complainClosed').text(response.complaints_closed);
            $('#callbackRequiredCount').text(response.callback_required_count);

             // RATING BAR LOGIC
            let ratingData = response.ratingcount;
            let totalRatings = 0;
            let ratingMap = {};

            // 1. Prepare total count and mapping
            ratingData.forEach(item => {
                ratingMap[item.rating] = item.count;
                totalRatings += item.count;
            });

            // 2. For each star 5 to 1
            [5, 4, 3, 2, 1].forEach(star => {
                let count = ratingMap[star] || 0;
                let percent = totalRatings > 0 ? (count / totalRatings * 100).toFixed(2) : 0;

                // Set width
                $(`.rating-bar-${star}`).css('width', percent + '%');

                // Set color
                let colorMap = {
                    5: '#4CAF50',
                    4: '#2196F3',
                    3: '#FF9800',
                    2: '#FFC107',
                    1: '#F44336'
                };
                $(`.rating-bar-${star}`).css('background-color', colorMap[star]);

                // Set text outside bar
                $(`.rating-percent-${star}`).text(`(${percent}%)`);
            });
            showCardLoader('complainClosed', false);
            renderComplaintTypeChart(response.type_of_complaints_count, response.total_complaints);

        }
    });
});
function getFilterParams() {
        const params = new URLSearchParams();
        params.append('from_date', document.getElementById('from_date')?.value || '');
        params.append('to_date', document.getElementById('to_date')?.value || '');
        params.append('honame', document.getElementById('honame')?.value || '');
        params.append('coname', document.getElementById('coname')?.value || '');
        params.append('doname', document.getElementById('doname')?.value || '');
        params.append('sdoname', document.getElementById('sdoname')?.value || '');
        params.append('type_of_complaint',document.getElementById('type_of_complaint')?.value || '');
        params.append('complaint_category', document.getElementById('complaint_category')?.value || '');
        params.append('complaint_subcategory', document.getElementById('complaint_subcategory')?.value || '');

        return params.toString();
    }

    function redirectToComplaintList(status) {
        const queryParams = getFilterParams();
        window.location.href = `/dashboard_complaint_list?status=${encodeURIComponent(status)}&${queryParams}`;
    }

    function redirectToRatingList(rating) {
    const queryParams = getFilterParams();
    window.location.href = `/complaints-by-rating?rating=${encodeURIComponent(rating)}&${queryParams}`;
    }
    function resetFilters() {
        window.location.href = "{{ route('dashboard') }}"; // Redirect without filters
    }
    function renderComplaintTypeChart(typeCounts, total) {
            const container = document.getElementById('complaintTypeBreakdown');
            container.innerHTML = '';

            if (typeCounts.length === 0) {
                container.innerHTML = '<p>No complaint types available</p>';
                return;
            }

            const row = document.createElement('div');
            row.classList.add('d-flex', 'justify-content-between', 'w-100');
            row.style.flexWrap = 'wrap';

            const colWidth = 100 / typeCounts.length;

            typeCounts.forEach((type) => {
                const percentage = ((type.count / total) * 100).toFixed(2);

                const col = document.createElement('div');
                col.style.flex = `0 0 ${colWidth}%`;
                col.style.fontSize = '1.1rem';
                col.style.fontWeight = '500';
                col.style.textAlign = 'center';

                col.innerHTML = `
                    <div>
                        <strong>${type.name_en}:</strong> (${percentage}%)
                    </div>
                `;

                row.appendChild(col);
            });

            container.appendChild(row);
        }
        setInterval(() => {
        document.querySelectorAll('.flip-card-small').forEach(card => {
            card.classList.toggle('flip');
            });
        }, 3000);
    </script>
@endsection