@extends('main')

@section('dynamic_page')
 <link href="{{asset('css/dataTables.dataTables.css')}}" rel="stylesheet">
 <link href="{{asset('css/buttons.dataTables.css')}}" rel="stylesheet">
<!-- Content Wrapper -->
<style>
    .info-box {
        background: #f8f9fa;
        /* padding: 2px; */
        border-radius: 8px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 14px;
        font-weight: 500;
    }
    .info-box strong {
        display: block;
        font-size: 16px;
        font-weight: bold;
        color: #007bff;
        margin-top: 5px;
    }
    .info-box-1 {
        background: #f8f9fa;
        /* padding: 2px; */
        border-radius: 8px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 14px;
        font-weight: 500;
    }
    .info-box-1 strong {
        display: block;
        font-size: 16px;
        font-weight: bold;
        color: #d01469;
        margin-top: 5px;
    }
    .g-5{
        right: -9px;
    }
</style>
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->
        <!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-flex justify-content-end mb-2 mt-n3">
                <a href="{{ url()->previous() }}" class="btn btn-success">
                    ← Back
                </a>
            </div>
            <div class="top-filter">
                <form id="searchForm">
                    <div class="row align-items-center g-2">
                        <div class="col-md-2">
                            <select class="form-control" name="select-type" id="select-type">
                                <option value="1">{{__('messages.Mobile Number')}}</option>
                                <option value="2">{{__('messages.Complaint Number')}}</option>
                                <option value="3">{{__('messages.Consumer Number')}}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="number" id="number" class="form-control" placeholder="{{__('messages.Consumer Number')}}">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary">{{__('messages.Search')}}</button>
                        </div>
                        <!-- Info boxes aligned in the same row -->
                        <div class="col-md-7">
                            <ul class="list-inline d-flex flex-wrap justify-content-start mb-0">
                                <li class="list-inline-item info-box-1" id="hoName" style="width: 21%;">{{__('messages.HO Name')}}:<strong>N/A</strong></li>
                                <li class="list-inline-item info-box-1" id="coName" style="width: 21%;">{{__('messages.CO Name')}}:<strong>N/A</strong></li>
                                <li class="list-inline-item info-box-1" id="doName" style="width: 21%;">{{__('messages.DO Name')}}:<strong>N/A</strong></li>
                                <li class="list-inline-item info-box-1" id="sdoName" style="width: 21%;">{{__('messages.SDO Name')}}:<strong>N/A</strong></li>
                            </ul>
                        </div>
                    </div>
                </form>
            </div>

           <div class="form-tab">
              <div class="tab-buttons">
                <!-- <button class="tab-button active" onclick="showTab('tab1', this)"><img src="{{url('')}}/images/consumer-icon.png">  {!! __('messages.Consumer Detail') !!} </button> -->
                <!-- Check if the user has permission to add -->
                <button class="tab-button" onclick="showTab('tab2', this)"><img src="{{url('')}}/images/create-complaint-icon.png"> {!! __('messages.Create Complaint') !!}</button>
                <button class="tab-button" onclick="showTab('tab3', this)"><img src="{{url('')}}/images/complain-history.png"> {!! __('messages.Billing History') !!}</button>
                <!-- <button class="tab-button" onclick="showTab('tab4', this)"><img src="{{url('')}}/images/consumption-icon.png"> {!! __('messages.Consumption History') !!}</button> -->
                <button class="tab-button" onclick="showTab('tab5', this)"><img src="{{url('')}}/images/payment-history.png"> {!! __('messages.Payment History') !!}</button>
                <button class="tab-button" onclick="showTab('tab6', this)"><img src="{{url('')}}/images/last-complaint.png"> {!! __('messages.Last Complaint Details') !!}</button>
                <button class="tab-button" onclick="showTab('tab7', this)"><img src="{{url('')}}/images/last-complaint.png"> {!! __('messages.FAQs Announcements') !!}</button>
                
              </div>
              <div id="feeterDown"></div>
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
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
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
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong id="frtUser">N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <div class="row justify-content-between g-3">
                                <div class="col-md-3 info-box" style="max-width: 16%;">
                                    <span>{{__('messages.Consumer Type')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 15%;">
                                    <span>{{__('messages.Tariff')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 15%;">
                                    <span>{{__('messages.Category')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 24%;">
                                    <span>{{__('messages.Feeder Name')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 19%;">
                                    <span>{{__('messages.Meter No.')}}:  <strong>N/A</strong></span>
                                </div>
                            </div>
                            <div class="row justify-content-between g-3 mt-2">
                                <div class="col-md-3 info-box" style="max-width: 19%;">
                                    <span>{{__('messages.Connection Date')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 15%;">
                                    <span>{{__('messages.Connection Load')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 24%;">
                                    <span>{{__('messages.Consumer Number')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 12%;">
                                    <span>{{__('messages.Smart Meter')}}:  <strong>N/A</strong></span>
                                </div>
                                <div class="col-md-3 info-box" style="max-width: 19%;">
                                    <span>{{__('messages.Solar Consumer')}}:  <strong>N/A</strong></span>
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
                                            <select name="c_area" id="c_area" onchange="fetchSdoNames()">
                                                <option value="" disabled selected>{{__('messages.Select Area')}}</option>
                                                <!-- Areas will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->
                                        <div class="col-md-4" id="sdo_name_field">
                                            <label>{{__('messages.SDO Name')}} </label>
                                            <select name="c_sdo_name" id="c_sdo_name">
                                                <option value="" disabled selected>{{__('messages.Select SDO Name')}}</option>
                                            </select>
                                        </div>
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
                                            <option value="">Select Type</option>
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
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                    </div><!-- row -->
                                    </div><!-- tab-heading -->
                                    <div class="container mt-4">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Bill Date</th>
                                                    <th>Bill Month</th>
                                                    <th>Total Bill Amount (Rs.)</th>
                                                    <th>Unit</th>
                                                </tr>
                                            </thead>
                                            <tbody id="billingHistoryTable">
                                                <!-- Dynamic rows will be inserted here -->
                                            </tbody>
                                        </table>
                                    </div>
                            
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <!-- <div class="tab-content" id="tab4">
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
                                                </tbody>
                                            </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div> -->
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
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                    </div>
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
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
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
                                        <th>{{__('messages.Description')}}</th>
                                        <th>{{__('messages.Complaint Date/Time')}}
                                        <th>{{__('messages.Status')}}</th>
                                        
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
                                        <th>{{__('messages.Created At')}}</th>
                                        <th>{{__('messages.Updated At')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($faqs as $faq)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $faq->question }}</td>
                                            <td>{{ $faq->answer }}</td>
                                            <td>{{ date('d/m/Y H:i:s', strtotime($faq->created_at)) }}</td>
                                            <td>{{ date('d/m/Y H:i:s', strtotime($faq->updated_at)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </div><!-- content -->
                    </div><!-- scroll-container -->
                </div><!-- tab-container -->
              </div>
              <div class="tab-content" id="tab8">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">{{__('messages.Feeder Down Time')}}</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li class="col-md-4 info-box">{{__('messages.FRT No')}}.: <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Technical No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Billing No')}}.:  <strong>N/A</strong></li>
                                            <li class="col-md-4 info-box">{{__('messages.Call Center No')}}.:  <strong>N/A</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                                </div><!-- tab-heading -->
                                    <div class="container mt-4">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                <th>Consumer No</th>
                                                <th>Consumer Name</th>
                                                <th>Feeder Code</th>
                                                <th>Feeder Name</th>
                                                <th>Outage Date</th>
                                                <th>From Time</th>
                                                <th>To Time</th>
                                                <th>Reason</th>
                                                </tr>
                                            </thead>
                                            <tbody id="feederDownTime">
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
            </div>
        </div>
        <!-- /.container-fluid -->
        
    </div>
    <!-- <div class="modal fade" id="myOutageModal" tabindex="-1" aria-labelledby="myOutageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myOutageModalLabel">Feeder Outage Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                <thead>
                    <tr>
                    <th>Consumer No</th>
                    <th>Consumer Name</th>
                    <th>Feeder Code</th>
                    <th>Feeder Name</th>
                    <th>Outage Date</th>
                    <th>From Time</th>
                    <th>To Time</th>
                    <th>Reason</th>
                    </tr>
                </thead>
                <tbody id="feederDownTime">
                </tbody>
                </table>
            </div>
            </div>
        </div>
    </div> -->
    <!-- End of Main Content -->
      <!-- Complaint View Modal START -->
    <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="largeModal" >
        <div id="overlay">
            <div class="cv-spinner"><span class="spinner"></span></div>
        </div>
            <div class="modal-dialog modal-lg" style="max-width: 80%; height: 80%;" id="printableArea">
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
                    <!-- <div class="text-right mt-2" style="margin-left: 12px;">
                        <button class="btn btn-primary" onclick="printDiv('printableArea')"><i class="fa fa-print" aria-hidden="true"></i></button>
                    </div> -->
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                </div>
                <div class="modal-body" style="overflow-y: auto;">
                    <div class="container">

                        <!-- Complaint Description Section -->
                        <div id="cf-data-container"></div>

                        <!-- Complaint History and Reopen History Side by Side -->
                        <div class="row mt-4">
                            <!-- Complaint History -->
                            <div class="col-md-12">
                                <h4 class="modal-title">Complaint History:</h4>
                                <div id="cf-data-container1"></div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
     <!-- Complaint View Modal END -->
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
        
        function openModelData(e){
            $('#largeModal').modal('show');
            $(document).ajaxSend(function() {
                $("#overlay").fadeIn(300);
            });
            $.ajax({
                url: "{{ url('api/complaint-record/') }}/"+e,
                type: "GET",
                headers: {
                    // 'Authorization': 'Bearer ' + token,
                    //'X-CSRF-TOKEN': csrf
                },
                dataType: "json",
                success: function(data) {
                        
                    var html = '';
                    var html1 = '';
                    var html2 = '';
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
            html1 +='<thead>';
            html1 +='<tr>';
            html1 +='<th>Sr No</th>'
            html1+='<th>Date/Time</th>';
            html1+='<th>Action Taken By</th>';
            html1+='<th>Currently Assigned To</th>';
            html1+='<th>Action</th>';
            html1+='<th>Remark</th>';
            html1+='</thead>';
            html1+= '<tbody>';
            let totalCount = data.combined_history.length;
            data.combined_history.forEach((user, index) => {
                // console.log(index);
                // console.log(user.last_complain_owner);
                // console.log(user.current_complain_owner);
                let action = '';
                
                const isLast = (index === data.combined_history.length - 1);
                if (isLast) {
                    action = (user.last_complain_owner !== user.current_complain_owner) ? 'Assign' : 'Resolved';
                } else {
                    if(user.last_complain_owner && user.current_complain_owner)
                    {
                        action = (user.last_complain_owner !== user.current_complain_owner) ? 'Reassign' : 'Resolved';
                    }
                    if(user.complaint_status && user.complaint_status == 10)
                    {
                        action = 'Follow Up';
                    }
                    if(user.complaint_status && user.complaint_status == 4)
                    {
                        action = 'Closed';
                        action += '<br><span style="font-size: 12px; font-weight: normal;">(consumer follow-up)</span>';
                    }
                }
                //  bottom to top serial number
                const serialNumber = totalCount - index+1;
                html1 += '<tr>';
                html1 += '<td>' + serialNumber + '</td>';
                html1 += '<td>' + (user.complain_date ?? 'N/A') + '</td>';
                html1 += '<td>' + (user.action_taken_by ?? '') + '</td>';
                html1 += '<td>'+ (user.assigned_user_name ?? '')+ '</td>';
                html1 += '<td style="font-weight:bold; padding:8px;">' + action + '</td>';
                html1 += '<td>' + (user.remarks || user.remark || 'N/A') + '</td>';
                html1 += '</tr>';
            });

            html1 += '<tr style="background-color:#f9f9f9; border-bottom:1px solid #ccc;">';
            html1 += '<td>1</td>';
            html1 += '<td>'+data.complaintdetail.complain_date+'</td>';
            html1 += '<td style="padding:8px;">' + data.complaintdetail.name+ '</td>';
            html1 += '<td style="padding:8px;">N/A</td>';
            html1 += '<td style="font-weight:bold; padding:8px;">Create</td>';
            html1 += '<td style="padding:8px;">N/A</td>';
            html1 += '</tr>';
            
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
</script>
<script>
    function closeImgModal() {
                 document.getElementById('#overlay').hide(); 
                document.getElementById('imgModal').style.display = 'none';
            }
    function zoomImage(src) {
        document.getElementById('fullImage').src = src;
        document.getElementById('imgModal').style.display = 'block';
    }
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

</script>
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

    // Collect form data
    const form = document.getElementById("RegisterComplaint");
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

    function fetchComplaintsData(searchVal, inputnumber, mobilenumber) {
        $("#complaintloader").hide();
        if(mobilenumber !=='' && searchVal === 1){
            $('#number').val(mobilenumber);
            $('#c_contact').val(mobilenumber);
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
                var tableContent1 = '';
                var serialNo = 1;
                var rows = "";
                var rowspay="";
                var rowsbilling="";
                if(data.success ===true){
                    let statusCode = data.consumerDetail?.statusCode || 200;
                    if(data.getMappedConsumerNo === 0){
                        $("#myModal").modal("hide");
                    if(data.consumerDetail !=='' && statusCode !==400 && statusCode !==503){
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
                        var SOLAR_CONSUMER = data.consumerDetail[0].SOLAR_CONSUMER;
                        var FEEDER_NAME = data.consumerDetail[0].FEEDER_NAME;
                        var METER_NO = data.consumerDetail[0].METER_NO;
                        let smartMeterText = (SMART_METER_CONS === "Y") ? "Yes" : (SMART_METER_CONS === "N") ? "No" : SMART_METER_CONS;
                        let sOLARCONSUMERText = (SOLAR_CONSUMER === "Y") ? "Yes" : (SOLAR_CONSUMER === "N") ? "No" : SOLAR_CONSUMER;
                        var Address = data.consumerDetail[0].ADD1+' ,'+ data.consumerDetail[0].ADD2;

                        $.each(data.frtbillingtechnicaldetail, function(index, users){
                            if(users.role_id === 11){
                               $(`li:nth-child(1) strong`).text(users.mobile_no);
                            }
                            if(users.role_id === 9){
                               $(`li:nth-child(3) strong`).text(users.mobile_no);
                            }
                            if(users.role_id === 10){
                               $(`li:nth-child(2) strong`).text(users.mobile_no);
                            }
                        });
                        $("div.col-md-3 span:eq(0) strong").text(CONNECTION_TYPE);
                        $("div.col-md-3 span:eq(1) strong").text(TARIFF);
                        $("div.col-md-3 span:eq(2) strong").text(CONS_CATEGORY);
                        $("div.col-md-3 span:eq(3) strong").text(FEEDER_NAME);
                        $("div.col-md-3 span:eq(4) strong").text(METER_NO);
                        $("div.col-md-3 span:eq(5) strong").text(CONNECTION_RELEASE_DATE);
                        $("div.col-md-3 span:eq(6) strong").text(LOAD);
                        $("div.col-md-3 span:eq(7) strong").text(CONS_NO);
                        $("div.col-md-3 span:eq(8) strong").text(smartMeterText);
                        $("div.col-md-3 span:eq(9) strong").text(sOLARCONSUMERText);

                        $('#c_no').val(CONS_NO);
                        $('#c_name').val(CONS_NAME);
                        $('#sdo_name_field').hide();
                        $('#c_sdo_name').removeAttr('required');
                        $('#c_address').val(Address);
                        $('#smart_meter_status').val(SMART_METER_CONS);
                        // HO, CO, DO, SDO
                        var ho_name = data.hodocosdoName.ho_name;
                        var co_name = data.hodocosdoName.co_name;
                        var do_name = data.hodocosdoName.do_name;
                        var sdo_name = data.hodocosdoName.sdo_name;
                        $('#hoName strong').text(ho_name);
                        $('#coName strong').text(co_name);
                        $('#doName strong').text(do_name);
                        $('#sdoName strong').text(sdo_name);

                    $("#complaintloader").hide();
                // Billing Data
                if(data.billinghistory !=='' ){
                    let billingpaymentData = data.billinghistory.billing;
                    let billingHistory = billingpaymentData.billamount.map((date, index) => ({
                            billamount: date,
                            billdate: billingpaymentData.billdate[index] || null,
                            billmonth: billingpaymentData.billmonth[index] || null,
                            unit: billingpaymentData.unit[index] || null,
                    }));
                    $.each(billingHistory, function(index, billingdata) {
                        let inputDate = billingdata.billdate; // YYYY-MM-DD format
                        let formattedDate;
                        if (inputDate && inputDate !== null && inputDate !== '') {
                        let parts = inputDate.split("-");
                            if (parts.length === 3) {
                                formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                            } else {
                                formattedDate = 'N/A';
                            }
                        } else {
                            formattedDate = 'N/A';
                        }
                        rowsbilling += `<tr style="font-size: 18px !important;">
                                    <td>${index + 1}</td>
                                    <td>${formattedDate}</td>
                                    <td>${billingdata.billmonth}</td>
                                    <td>${billingdata.billamount}</td>
                                    <td>${billingdata.unit}</td>
                                </tr>`;
                    });
                    $("#billingHistoryTable").html(rowsbilling);
                    
                    let consumptionHistoryData = data.billinghistory.billing;
                    let consumptionHistory = consumptionHistoryData.billdate.map((date, index) => ({
                            billdate: date,
                            unit: consumptionHistoryData.unit[index] || null,
                            billamount: consumptionHistoryData.billamount[index] || null,
                            
                    }));
                    let paymentData = data.billinghistory.payment;
                    let paymentHistory = paymentData.paiddate.map((date, index) => ({
                            paiddate: date,
                            paidamount: paymentData.paidamount[index] || null,
                            paymode: paymentData.paymode[index] || null,
                            receiptno: paymentData.receiptno[index] || null
                    }));
                    $.each(paymentHistory, function(index, paymenthist) {
                        let inputDate = paymenthist.paiddate; // YYYY-MM-DD format
                        let formattedDate;
                        if (inputDate && inputDate !== null && inputDate !== '') {
                        let parts = inputDate.split("-");
                            if (parts.length === 3) {
                                formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                            } else {
                                formattedDate = 'N/A';
                            }
                        } else {
                            formattedDate = 'N/A';
                        }
                        rowspay += `<tr style="font-size: 18px !important;">
                                    <td>${paymenthist.receiptno}</td>
                                    <td>${formattedDate}</td>
                                    <td>${formattedDate}</td>
                                    <td>${paymenthist.paidamount}</td>
                                    <td>${paymenthist.paymode}</td>
                                </tr>`;
                    });
                    $("#paymentHistory").html(rowspay);
                }
                /// Billing End
                    var tableContent1 ='';
                    if (data.dgvclAreaOutageApi.status === 99) {
                        $.each(data.dgvclAreaOutageApi.data, function(index, data){
                            tableContent1 += `<p style="color:#d01469;">
                                <strong>Consumer No:</strong> ${data.ConsumerNo}
                                <strong>Consumer Name:</strong> ${data.ConsumerName}
                                <strong>Feeder Code:</strong> ${data.FeederCode}
                                <strong>Feeder Name:</strong> ${data.FeederName}
                                <strong>Outage Date:</strong> ${data.OutageDate}
                                <strong>From Time:</strong> ${data.FromTime}
                                <strong>To Time:</strong> ${data.ToTime}
                                <strong>Reason:</strong> ${data.Reason}</p>`;
                        })
                    }
                    $('#feeterDown').html(tableContent1);
                    }else{
                        $("#complaintloader").hide();
                        toastr.error('Our DGVCL API service is temporarily unavailable.')
                    }
                    // Loop through the data and append it to the table
                    $.each(data.consumer_complaint, function(index, complaint) {
                        tableContent += '<tr>';
                        tableContent += '<td>' + serialNo++ + '</td>';
                        tableContent += '<td><a href="#" onclick="openModelData(' + complaint.id + ')" data-toggle="modal" data-target=\'#largeModal\' alt="Click and View Complaint">' + complaint.complain_no + '</a></td>';
                        tableContent += '<td>' + complaint.complainant_name + '</td>';
                        tableContent += '<td>' + complaint.mobile_no + '</td>';
                        tableContent += '<td>' + complaint.exact_location + '</td>';
                        tableContent += '<td>' + complaint.category + '</td>';
                        tableContent += '<td>' + complaint.subcategory + '</td>';
                        tableContent += '<td>' + complaint.description + '</td>';
                        tableContent += '<td>' + complaint.complain_date + '</td>';
                        tableContent += '<td>' + 
                        (complaint.complain_status == 1 ? 'Open' : 
                        complaint.complain_status == 2 ? 'Pending' : 
                        complaint.complain_status == 3 ? 'Resolved' : 
                        complaint.complain_status == 4 ? 'Closed' : 
                        '') + 
                        '</td>';
                        tableContent += '</tr>';
                    });
                    // Insert the rows into the table body
                    $('#ComplaintData').html(tableContent);
                    }else{
                        $("#complaintloader").hide();
                        $("#myModal").remove();
                        var modelHTML = '';
                        if (data.getMappedConsumerNo !== 0 && Array.isArray(data.getMappedConsumerNo)) {
                            let modalContent = (data.getMappedConsumerNo || []).map((consumerNo, index) => `
                                <div class="form-check d-flex align-items-center" style="border: 1px solid black; padding: 8px; border-radius: 5px; margin-bottom:4px;">
                                    <input class="form-check-input" type="radio" name="consumerNO" 
                                        id="consumer_${index}" value="${consumerNo}" 
                                        style="margin: 0 10px 0 0; transform: scale(1.2);">
                                    <label class="form-check-label" for="consumer_${index}" 
                                        style="font-size: 18px; font-weight: 600;padding-left: 22px;">
                                        ${consumerNo}
                                    </label>
                                </div>
                            `).join('');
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
                        $('#myModal').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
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
            error: function(xhr, status, error, errors) {
                // Handle errors (optional)
                $("#complaintloader").hide();
                toastr.error('Our DGVCL API service is temporarily unavailable.', 'Error');
                //toastr.error('The mobile number or consumer number you entered is not registered.', 'Error');
                //console.log('Error fetching complaints:', error);
            }
        });
    }
    // Handle form submission
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();  // Prevent default form submission
        
        // Get the selected drop-down value and the number entered in the input field
        var searchVal = $('#select-type').val();
        var inputnumber = $('#number').val();
        
        //$('#c_contact').val(inputnumber);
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
       // window.open('https://dgvclcrm.cyfuture.cloud/dashboard/complaintregister/8851347758');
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
document.addEventListener("DOMContentLoaded", function () {
        const cNoInput = document.getElementById("c_no");
        const sdoField = document.getElementById("sdo_name_field");
        const sdoSelect = document.getElementById("c_sdo_name");

        function toggleSdoField() {
            if (cNoInput.value.trim() === "") {
                sdoField.style.display = "block"; // show if consumer no is blank
                sdoSelect.setAttribute("required", "required"); 
            } else {
                sdoField.style.display = "none"; // hide if consumer no is present
                sdoSelect.removeAttribute("required");
            }
        }
        // Initial check in case pre-filled
        toggleSdoField();

        // Bind event
        cNoInput.addEventListener("input", toggleSdoField);
    });
    // function loadFeederDownTime(buttonElement) {
    //     $('#myOutageModal').modal('show');
    // }

</script>


@endsection

@section('scripts')

@endsection