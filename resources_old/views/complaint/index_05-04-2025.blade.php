@extends('main')

@section('dynamic_page')
 <link href="{{asset('css/dataTables.dataTables.css')}}" rel="stylesheet">
 <link href="{{asset('css/buttons.dataTables.css')}}" rel="stylesheet">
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
           <div class="top-filter">
                <form id="searchForm">
                    <div class="row">
                    <div class="col-md-2">
                        <select class="form-control" name="select-type" id="select-type">
                            <option value="3">{{__('messages.Consumer Number')}}</option>
                            <option value="1">{{__('messages.Mobile Number')}}</option>
                            <option value="2">{{__('messages.Complaint Number')}}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="number" id="number" class="form-control" placeholder="{{__('messages.Consumer Number')}}">
                    </div>
                    <div class="col-md-1">
                        <button type="submit">{{__('messages.Search')}}</button>
                    </div>
                    </div><!-- row -->
                </form>
           </div><!-- top-filter -->
           <div class="form-tab">
              <div class="tab-buttons">
                <!-- <button class="tab-button active" onclick="showTab('tab1', this)"><img src="{{url('')}}/images/consumer-icon.png">  {!! __('messages.Consumer Detail') !!} </button> -->

                <!-- Check if the user has permission to add -->
                @if($userPermission && $userPermission->add == 1)
                <button class="tab-button" onclick="showTab('tab2', this)"><img src="{{url('')}}/images/create-complaint-icon.png"> {!! __('messages.Create Complaint') !!}</button>
                @endif
                <button class="tab-button" onclick="showTab('tab3', this)"><img src="{{url('')}}/images/complain-history.png"> {!! __('messages.Billing History') !!}</button>
                <button class="tab-button" onclick="showTab('tab4', this)"><img src="{{url('')}}/images/consumption-icon.png"> {!! __('messages.Consumption History') !!}</button>
                <button class="tab-button" onclick="showTab('tab5', this)"><img src="{{url('')}}/images/payment-history.png"> {!! __('messages.Payment History') !!}</button>
                <button class="tab-button" onclick="showTab('tab6', this)"><img src="{{url('')}}/images/last-complaint.png"> {!! __('messages.Last Complaint Details') !!}</button>
                <button class="tab-button" onclick="showTab('tab7', this)"><img src="{{url('')}}/images/last-complaint.png"> {!! __('messages.FAQs Announcements') !!}</button>
              </div>

              @if($numbertype==1)
              <p class="p-10 bg-crm-highlight-red num-highlight pulse"><span>VIP Consumer</span></p>
              @elseif($numbertype==2)
              <p class="p-10 bg-crm-highlight-yellow num-highlight pulse"><span>Notorious Consumer</span></p>
              @endif
              <div id="complaintloader" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; text-align: center;"><div class="cv-spinner"><span class="spinner"></span></div></div> 
              <div class="tab-content " id="tab1">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Consumer Details')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer number" type="text" name="consumer_number" id="consumer_number" >
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="consumer_name" id="consumer_name" value="{{ $consumer->isNotEmpty() ? $consumer->first()->f_name : '' }}">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="consumer_type" id="consumer_type">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="consumer_status" id="consumer_status">
                                    </div><!-- col-md-6 -->
                                    <!-- <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div> -->
                                    <!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="email_id" id="email_id" value="{{ $consumer->isNotEmpty() ? $consumer->first()->email : '' }}">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="tariff" id="tariff">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="category" id="category">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="connection_date" id="connection_date">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Load</label>
                                        <input placeholder="Connection load" type="text" name="connection_load" id="connection_load">
                                    </div><!-- col-md-6 -->
                                    
                                    
                                   
                                </div><!-- row -->
                            </form>
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div><!-- tab-content -->
              <div class="tab-content active" id="tab2">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                        <div id="complaintCreateloader" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; text-align: center;"><div class="cv-spinner"><span class="spinner"></span></div></div> 
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Create Complain')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <div class="row">
                                <div class="col-md-4">
                                    <span>{{__('messages.Consumer Type')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-4">
                                    <span>{{__('messages.Tariff')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-4">
                                    <span>{{__('messages.Category')}}:  <strong>N/A</strong></span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <span>{{__('messages.Connection Date')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-4">
                                    <span>{{__('messages.Connection Load')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-4">
                                    <span>{{__('messages.Consumer Number')}}:  <strong>N/A</strong></span>
                                </div>
                            </div>
                            <div class="" style="text-decoration: underline;"></div>
                            <form id="RegisterComplaint">
                                <div class="row mt-4">
                                <input type="hidden" name="complaint_source" value="{{$complaint_source}}">
                                <input type="hidden" name="user_role_id" value="{{$role_id}}">
                                <input type="hidden" name="smart_meter_status" id="smart_meter_status">
                                <!-- Grievances & Complaints Dropdown -->
                                <div class="col-md-4">
                                    <label>{{__('messages.Select Type')}}</label>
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
                                        <label>{{__('messages.Category')}} (<span style="color:red;">*</span>)</label>
                                        <select name="c_category" id="c_category" onchange="fetchSubcategories()">
                                            <option value="" disabled selected>{{__('messages.Select Category')}}</option>
                                            <!-- Categories will be populated dynamically here -->
                                        </select>
                                    </div><!-- col-md-6 -->
                                    <!-- <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="c_tariff" id="c_tariff">
                                    </div> -->
                                    <!-- col-md-6 -->
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>{{__('messages.SubCategory')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_subcategory" id="c_subcategory">
                                                <option value="" disabled selected>{{__('messages.Select Subcategory')}}</option>
                                                <!-- Subcategories will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->
                                        <div class="col-md-4">
                                            <label>{{__('messages.District')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_district" id="c_district" onchange="fetchTalukas()">
                                                <option value="" disabled selected>{{__('messages.Select District')}}</option>
                                                <!-- Districts will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->

                                        <div class="col-md-4">
                                            <label>{{__('messages.Taluka')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_taluka" id="c_taluka" onchange="fetchAreas()">
                                                <option value="" disabled selected>{{__('messages.Select Taluka')}}</option>
                                                <!-- Talukas will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->

                                        <div class="col-md-4">
                                            <label>{{__('messages.Area')}} (<span style="color:red;">*</span>)</label>
                                            <select name="c_area" id="c_area">
                                                <option value="" disabled selected>{{__('messages.Select Area')}}</option>
                                                <!-- Areas will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->
                                        <div class="col-md-4">
                                            <label>{{ __('messages.Select Priority') }}</label>
                                                <select name="c_priority" id="c_priority">
                                                    <option value="" disabled selected>{{ __('messages.Select Priority') }}</option>
                                                    @foreach($priorities as $priority)
                                                        <option value="{{ $priority->id }}">{{ $priority->value }}</option>
                                                    @endforeach
                                                </select>
                                        </div><!-- col-md-4 -->
                                        <div class="col-md-4" id="hideShow">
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
                                            <span id="btnLoader" class="loader hidden"></span>
                                        </button>
                                    </div>
                                </div><!-- row -->
                            </form>
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <div class="tab-content" id="tab3">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Billing Hist')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                    <div class="container mt-4">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Bill Date</th>
                                                    <th>Bill Month</th>
                                                    <th>Total Bill Amount (Rs.)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="billingHistoryTable">
                                                <!-- Dynamic rows will be inserted here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <div class="tab-content" id="tab4">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Consumption Hist')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                    <div class="container mt-4">
                                            <table class="table table-striped table-bordered">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Unit No</th>
                                                        <th>Total Amount (Rs.)</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="consumptionHistory">
                                                    <!-- Dynamic rows will be inserted here -->
                                                </tbody>
                                            </table>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <div class="tab-content" id="tab5">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Payment Hist')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                    <div class="container mt-4">
                                            <table class="table table-striped table-bordered">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Invoice No</th>
                                                        <th>Billing Date</th>
                                                        <th>Due Date</th>
                                                        <th>Paid Amount (Rs.)</th>
                                                        <th>Payment Mode</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="paymentHistory">
                                                    <!-- Dynamic rows will be inserted here -->
                                                </tbody>
                                            </table>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <div class="tab-content" id="tab6">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Last Complaint Det')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>FRT No.: <strong>N/A</strong></li>
                                            <li>Technical No.:  <strong>N/A</strong></li>
                                            <li>Billing No.:  <strong>N/A</strong></li>
                                            <li>Call Center No.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            
                        <div class="table-responsive">
                            <table class="table table-bordered" id="consumeCompListTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>{{__('messages.S.No')}}</th>
                                        <th>{{__('messages.Complaint Number')}}</th>
                                        <th>{{__('messages.Complainant Name')}}</th>
                                        <th>{{__('messages.Consumer Mobile')}}</th>
                                        <th>{{__('messages.Consumer Address')}}</th>
                                        <th>{{__('messages.Category')}}</th>
                                        <th>{{__('messages.SubCategory')}}</th>
                                        <th>{{__('messages.SDO No')}}</th>
                                        
                                    </tr>
                                </thead>
                                <tbody id="ComplaintData">
                                    <!-- Table data will be populated here dynamically via AJAX -->
                                </tbody>
                            </table>
                        </div>

                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
               <div class="tab-content" id="tab7">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.FAQs/Announcement')}}</h2>
                                    </div>
                                   
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable"  cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('messages.Question')}}</th>
                                        <th>{{__('messages.Answer')}}</th>
                                        
                                      
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($faqs as $faq)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $faq->question }}</td>
                                            <td>{{ $faq->answer }}</td>
                                            
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
            </div>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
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
$( document ).ready(function() {
    new DataTable('#consumeCompListTable', {
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                //pageLength: 50 // Default page length
            }
        },
        
    });
});

   // Declare a global variable to store categories data
   let categoriesData = [];

// Fetch categories on page load
//Fetch city details on page load
window.onload = function() {
    fetchCategories();
    fetchCityDetails();
};

// Function to fetch categories from the API
function fetchCategories() {
    fetch('/api/getcomplaint_category')  // Replace with the URL for your Category API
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

document.getElementById("RegisterComplaint").addEventListener("submit", function (e) {
    e.preventDefault();

    // Collect form data
    var complaintSource = $('input[name="complaint_source"]').val();
    var user_role_id = $('input[name="user_role_id"]').val();
    var smart_meter_status = $('input[name="smart_meter_status"]').val();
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
        district: formData.get('c_district'),
        taluka: formData.get('c_taluka'),
        area: formData.get('c_area'),
        complaint_source: complaintSource,
        is_grievance:formData.get('c_type'),
        disposition:formData.get('disposition'),
        user_role_id:user_role_id,
        smart_meter_status:smart_meter_status,
        complaint_priority:formData.get('c_priority'),
    };

    // console.log(mappedData);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    document.getElementById('btnText').textContent = "Submitting...";
    document.getElementById('btnLoader').classList.remove('hidden');
    document.getElementById('submitBtn').disabled = true;
    // Send the data to your API using fetch
    fetch('/api/register_complaint', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(mappedData),
        beforeSend: function () {
            $("#complaintCreateloader").show();
        },
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('btnText').textContent = "Submit";
        document.getElementById('btnLoader').classList.add('hidden');
        document.getElementById('submitBtn').disabled = false;
        if (data.success) {
            $("#complaintCreateloader").hide();
            alert(data.message); // Display the success message with the complaint number
            window.location.href = '/dashboard/newcomplaintlist';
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

$(document).ready(function () {
  $("form").submit(function (event) {
    var csrf = $('meta[name="csrf-token"]').attr('content');
    var formData = {
      //type: $("#name").val(),
      number: $("#number").val(),
    };

    $.ajax({
      type: "POST",
      url: "{{ route('searchpost') }}",
      data: formData,
      headers: {
            'X-CSRF-TOKEN': csrf 
        },
      dataType: "json",
      encode: true,
    }).done(function (data) {
      console.log(data);
    });
    event.preventDefault();
  });
});


//Brijesh Ajax 
//$(document).ready(function() {
   // $("#complaintloader").hide();
    // Function to fetch complaints data based on form values
    function fetchComplaintsData(searchVal, inputnumber, mobilenumber) {
        $("#complaintloader").hide();
        if(mobilenumber !==''){
            $('#number').val(mobilenumber);
        }
         //alert(mobilenumber)
        $.ajax({
            url: '{{ route("api.complaint-lastrecords") }}', // Route to fetch data
            method: 'GET',
            data: { urlnumber: mobilenumber, inputnumber:inputnumber, drop_value: searchVal },
            dataType: 'json',
            beforeSend: function () {
                $("#complaintloader").show();
            },
            success: function(data) {
                var tableContent = '';
                var serialNo = 1;
                var rows = "";
                var rowspay="";
                var rowsbilling="";
                if(data.success ===true){
                    let statusCode = data.consumerDetail?.statusCode || 200;
                    if(data.getMappedConsumerNo === 0){
                        $("#myModal").modal("hide");
                        if(data.billinghistory !=='' && data.consumerDetail !=='' && statusCode !==400){
                        fetchCityDetails(data.consumerDetail[0].LT_LOC_CODE);
                        var sdoNumber = data.consumerDetail[0].SDO_CODE;
                        var chiefEngineerNumber = '12345';
                        var CONS_NO = data.consumerDetail[0].CONS_NO;
                        var CONNECTION_RELEASE_DATE = data.consumerDetail[0].CONNECTION_RELEASE_DATE;
                        var CONNECTION_TYPE = data.consumerDetail[0].CONNECTION_TYPE;
                        var CONS_CATEGORY = data.consumerDetail[0].CONS_CATEGORY;
                        var LOAD = data.consumerDetail[0].LOAD;
                        var TARIFF = data.consumerDetail[0].TARIFF;
                        var CONS_NAME = data.consumerDetail[0].CONS_NAME;
                        var SMART_METER_CONS = data.consumerDetail[0].SMART_METER_CONS;
                        var Address = data.consumerDetail[0].ADD1+' ,'+ data.consumerDetail[0].ADD2;
                        $.each(data.frtbillingtechnicaldetail, function(index, users){
                            $(`li:nth-child(${index+1}) strong`).text(users.mobile_no);
                        });
                        $("div.col-md-4 span:eq(0) strong").text(CONNECTION_TYPE);
                        $("div.col-md-4 span:eq(1) strong").text(TARIFF);
                        $("div.col-md-4 span:eq(2) strong").text(CONS_CATEGORY);
                        $("div.col-md-4 span:eq(3) strong").text(CONNECTION_RELEASE_DATE);
                        $("div.col-md-4 span:eq(4) strong").text(LOAD);
                        $("div.col-md-4 span:eq(5) strong").text(CONS_NO);

                        $('#c_no').val(CONS_NO);
                        $('#c_name').val(CONS_NAME);
                        $('#c_address').val(Address);
                        $('#smart_meter_status').val(SMART_METER_CONS);

                    $("#complaintloader").hide();
                    let billingpaymentData = data.billinghistory.billing;
                    let billingHistory = billingpaymentData.billamount.map((date, index) => ({
                            billamount: date,
                            billdate: billingpaymentData.billdate[index] || null,
                            billmonth: billingpaymentData.billmonth[index] || null,
                    }));
                    $.each(billingHistory, function(index, billingdata) {
                        let inputDate = billingdata.billdate; // YYYY-MM-DD format
                        let parts = inputDate.split("-"); // Split into array
                        let formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        rowsbilling += `<tr style="font-size: 18px !important;">
                                    <td>${index + 1}</td>
                                    <td>${formattedDate}</td>
                                    <td>${billingdata.billmonth}</td>
                                    <td>${billingdata.billamount}</td>
                                </tr>`;
                    });
                    $("#billingHistoryTable").html(rowsbilling);
                    let consumptionHistoryData = data.billinghistory.billing;
                    let consumptionHistory = consumptionHistoryData.billdate.map((date, index) => ({
                            billdate: date,
                            unit: consumptionHistoryData.unit[index] || null,
                            billamount: consumptionHistoryData.billamount[index] || null,
                            
                    }));
                    $.each(consumptionHistory, function(index, unitValue) {
                        let inputDate = unitValue.billdate; // YYYY-MM-DD format
                        let parts = inputDate.split("-"); // Split into array
                        let formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        rows += `<tr style="font-size: 18px !important;">
                                    <td>${index + 1}</td>
                                    <td>${unitValue.unit}</td> 
                                    <td>${unitValue.billamount}</td> 
                                    <td>${formattedDate}</td> 
                                </tr>`;
                    });
                    $("#consumptionHistory").html(rows);
                    let paymentData = data.billinghistory.payment;
                    let paymentHistory = paymentData.paiddate.map((date, index) => ({
                            paiddate: date,
                            paidamount: paymentData.paidamount[index] || null,
                            paymode: paymentData.paymode[index] || null,
                            receiptno: paymentData.receiptno[index] || null
                    }));
                    $.each(paymentHistory, function(index, paymenthist) {
                        let inputDate = paymenthist.paiddate; // YYYY-MM-DD format
                        let parts = inputDate.split("-"); // Split into array
                        let formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        rowspay += `<tr style="font-size: 18px !important;">
                                    <td>${paymenthist.receiptno}</td>
                                    <td>${formattedDate}</td>
                                    <td>${formattedDate}</td>
                                    <td>${paymenthist.paidamount}</td>
                                    <td>${paymenthist.paymode}</td>
                                </tr>`;
                    });
                        $("#paymentHistory").html(rowspay);
                    }else{
                        $("#complaintloader").hide();
                    }
                    // Loop through the data and append it to the table
                    $.each(data.consumer_complaint, function(index, complaint) {
                        tableContent += '<tr>';
                        tableContent += '<td>' + serialNo++ + '</td>';
                        tableContent += '<td>' + complaint.complain_no + '</td>';
                        tableContent += '<td>' + complaint.complainant_name + '</td>';
                        tableContent += '<td>' + complaint.mobile_no + '</td>';
                        tableContent += '<td>' + complaint.exact_location + '</td>';
                        tableContent += '<td>' + complaint.category + '</td>';
                        tableContent += '<td>' + complaint.subcategory + '</td>';
                        tableContent += '<td>' + complaint.description + '</td>';
                        tableContent += '</tr>';
                    });
                    // Insert the rows into the table body
                    $('#ComplaintData').html(tableContent);
                    }else{
                        $("#complaintloader").hide();
                        $("#myModal").remove();
                        var modelHTML = '';
                        if (data.getMappedConsumerNo !== 0 && Array.isArray(data.getMappedConsumerNo)) {
                        let modalContent = (data.getMappedConsumerNo || []).map(consumerNO => `
                                <div class="form-check d-flex align-items-center" style="border: 1px solid black; padding: 8px; border-radius: 5px; margin-bottom:4px;">
                                    <input class="form-check-input" type="radio" name="consumerNO" 
                                        id="consumer_${consumerNO.consumer_no}" value="${consumerNO.consumer_no}" 
                                        style="margin: 0 10px 0 0; transform: scale(1.2);">
                                    <label class="form-check-label" for="consumer_${consumerNO.consumer_no}" 
                                        style="font-size: 18px; font-weight: 600;padding-left: 22px;">
                                        ${consumerNO.consumer_no}
                                    </label>
                                </div>
                            `).join("");
                        modelHTML =`<!-- Modal -->
                                    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form id="searchFormMoreCon">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="myModalLabel">Multiple Consumer Numbers</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        ${modalContent}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-primary" onclick="getSelectedConsumer(${searchVal})">Find Detail</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>`;
                        $("body").append(modelHTML);
                        $("#myModal .modal-body").html(modalContent);
                        $("#myModal").modal("show");
                        //alert();
                      }
                    }
                }else{
                    $("#complaintloader").hide();
                    var index = 0;
                    $.each(data.errors, function(key, value) {
                        toastr.error(value, 'Error')
                    });
                }
            },
            error: function(xhr, status, error) {
                // Handle errors (optional)
                $("#complaintloader").hide();
                toastr.error('Consumer Number does not exist!', 'Error');
                console.log('Error fetching complaints:', error);
            }
        });
    }
    // Handle form submission
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();  // Prevent default form submission

        // Get the selected drop-down value and the number entered in the input field
        var searchVal = $('#select-type').val();
        var inputnumber = $('#number').val();
        
        // Get the mobile number from the current URL (if needed, or use number from input)
        var currentUrl = window.location.href;
        var mobilenumber = currentUrl.match(/\/(\d+)$/);
       
        if (mobilenumber && mobilenumber[1]) {
            mobilenumber = mobilenumber[1];
        } else {
            mobilenumber = '';  // Use the input number as fallback
        }
        // Call the function to fetch complaints data with the selected values
        fetchComplaintsData(searchVal, inputnumber, mobilenumber);
    });

    // Call fetchComplaintsData when the page loads (without form submission)
    // This will fetch data based on initial form values or page URL.
    var searchVal = $('#select-type').val();  // Get selected type
    var inputnumber = $('#number').val();  // Get entered number

    // Get the mobile number from the current URL (fallback to the input number if no match)
    var currentUrl = window.location.href;
    var mobilenumber = currentUrl.match(/\/(\d+)$/);
    if (mobilenumber && mobilenumber[1]) {
        mobilenumber = mobilenumber[1];
        fetchComplaintsData(searchVal, inputnumber, mobilenumber);
    } else {
        mobilenumber = '';  // Use the input number as fallback
    }
    //for url mobile Call the function to fetch complaints data on page load
    


//});

function getSelectedConsumer(searchVals) {
    let searchVal = (searchVals === 1) ? 3 : searchVals;
    
    let selectedConsumer = document.querySelector('input[name="consumerNO"]:checked');
    if (selectedConsumer) {
        var inputnumber = selectedConsumer.value;
        var mobilenumber= '';
        fetchComplaintsData(searchVal, inputnumber, mobilenumber);
    } else {
        alert("Please select a consumer number.");
    }
}

</script>

@endsection