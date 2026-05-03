@extends('main')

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
            <!-- Page Heading -->
           <div class="top-filter">
               <div class="row">
                   
                   <div class="col-md-2">
                       <input type="text" class="form-control" placeholder="Number">
                   </div>
                   
                   <div class="col-md-2">
                       <select class="form-control">
                           <option>Consumer Number</option>
                       </select>
                   </div>
                   <div class="col-md-1">
                       <button>Search</button>
                   </div>

                   
               </div><!-- row -->
           </div><!-- top-filter -->
           <div class="form-tab">
              <div class="tab-buttons">
                <button class="tab-button active" onclick="showTab('tab1', this)"><img src="{{url('')}}/images/consumer-icon.png">  {!! __('messages.Consumer Detail') !!} </button>

                <!-- Check if the user has permission to add -->
                @if($userPermission && $userPermission->add == 1)
                <button class="tab-button" onclick="showTab('tab2', this)"><img src="{{url('')}}/images/create-complaint-icon.png"> {!! __('messages.Create Complaint') !!}</button>
                @endif

                <button class="tab-button" onclick="showTab('tab3', this)"><img src="{{url('')}}/images/complain-history.png"> {!! __('messages.Complain History') !!}</button>
                <button class="tab-button" onclick="showTab('tab4', this)"><img src="{{url('')}}/images/consumption-icon.png"> {!! __('messages.Consumption History') !!}</button>
                <button class="tab-button" onclick="showTab('tab5', this)"><img src="{{url('')}}/images/payment-history.png"> {!! __('messages.Payment History') !!}</button>
                <button class="tab-button" onclick="showTab('tab6', this)"><img src="{{url('')}}/images/last-complaint.png"> {!! __('messages.Last Complaint Details') !!}</button>
              </div>

              @if($numbertype==1)
              <p class="p-10 bg-crm-highlight-red num-highlight pulse"><span>VIP Consumer</span></p>
              @elseif($numbertype==2)
              <p class="p-10 bg-crm-highlight-yellow num-highlight pulse"><span>Notorious Consumer</span></p>
              @endif
              
              <div class="tab-content active" id="tab1">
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
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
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
              <div class="tab-content" id="tab2">
                <div class="tab-container">
                    <div class="scroll-container">
                        <div class="content">
                            <div class="tab-heading">
                                <div class="row align-items-center">
                                    <div class="col-md">
                                        <h2 class="heading2">Create Complaint</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form id="RegisterComplaint">
                                <div class="row">
                                <input type="hidden" name="complaint_source" value="{{$complaint_source}}">
                                <!-- Grievances & Complaints Dropdown -->
                            <div class="col-md-6">
                                <label>Grievances & Complaints</label>
                                <select name="c_grievance" id="c_grievance">
                                    <option value="" disabled selected>Select Grievance/Complaint</option>
                                    <option value="billing_issue">Billing Issue</option>
                                    <option value="service_disruption">Service Disruption</option>
                                    <option value="meter_fault">Meter Fault</option>
                                    <option value="other">Other</option>
                                </select>
                            </div><!-- col-md-6 -->
                                <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="c_no" id="c_no">
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="c_name" id="c_name">
                                    </div><!-- col-md-6 -->

                                    

                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="c_contact" id="c_contact">
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="c_email" id="c_email">
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address" name="c_address" id="c_address"></textarea>
                                    </div><!-- col-md-12 -->

                                    <!-- <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="c_tariff" id="c_tariff">
                                    </div> -->
                                    <!-- col-md-6 -->

                                    
                                    <div class="col-md-6">
                                            <label>Category</label>
                                            <select name="c_category" id="c_category" onchange="fetchSubcategories()">
                                                <option value="" disabled selected>Select Category</option>
                                                <!-- Categories will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->

                                        <div class="col-md-6">
                                            <label>SubCategory</label>
                                            <select name="c_subcategory" id="c_subcategory">
                                                <option value="" disabled selected>Select Subcategory</option>
                                                <!-- Subcategories will be populated dynamically here -->
                                            </select>
                                        </div><!-- col-md-6 -->

                                    <div class="col-md-12">
                                        <label>Complaint Description</label>
                                        <textarea placeholder="Enter address" name="c_description" id="c_description"></textarea>
                                    </div><!-- col-md-12 -->



                                    <div class="col-md-6">
                                        <label>District</label>
                                        <select name="c_district" id="c_district" onchange="fetchTalukas()">
                                            <option value="" disabled selected>Select District</option>
                                            <!-- Districts will be populated dynamically here -->
                                        </select>
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-6">
                                        <label>Taluka</label>
                                        <select name="c_taluka" id="c_taluka" onchange="fetchAreas()">
                                            <option value="" disabled selected>Select Taluka</option>
                                            <!-- Talukas will be populated dynamically here -->
                                        </select>
                                    </div><!-- col-md-6 -->

                                    <div class="col-md-6">
                                        <label>Area</label>
                                        <select name="c_area" id="c_area">
                                            <option value="" disabled selected>Select Area</option>
                                            <!-- Areas will be populated dynamically here -->
                                        </select>
                                    </div><!-- col-md-6 -->

                                    
                                    <div class="col-md-12 text-center">
                                        <button class="submitbtn">Submit</button>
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
                                        <h2 class="heading2">Complain History</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                </div><!-- row -->
                            </form>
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
                                        <h2 class="heading2">Consumption History</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                </div><!-- row -->
                            </form>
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
                                        <h2 class="heading2">Payment History</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                </div><!-- row -->
                            </form>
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
                                        <h2 class="heading2">Last Complaint Details</h2>
                                    </div>
                                    <div class="col-md">
                                        <ul>
                                            <li>SDO No  <strong>994562689010</strong></li>
                                            <li>Chief Engineer No  <strong>8945858312</strong></li>
                                        </ul>
                                    </div>
                                </div><!-- row -->
                            </div><!-- tab-heading -->
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Number</label>
                                        <input placeholder="Consumer Number" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Name</label>
                                        <input placeholder="Consumer Name" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Type</label>
                                        <input placeholder="Consumer Type" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Consumer Status</label>
                                        <input placeholder="Consumer Status" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Contact No</label>
                                        <input placeholder="Contact No" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Email ID</label>
                                        <input placeholder="Email ID" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-12">
                                        <label>Address</label>
                                        <textarea placeholder="Enter address"></textarea>
                                    </div><!-- col-md-12 -->
                                    <div class="col-md-6">
                                        <label>Tariff</label>
                                        <input placeholder="Tariff" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Category</label>
                                        <input placeholder="Category" type="text" name="">
                                    </div><!-- col-md-6 -->
                                    <div class="col-md-6">
                                        <label>Connection Date</label>
                                        <input placeholder="Connection Date" type="text" name="">
                                    </div><!-- col-md-6 -->
                                </div><!-- row -->
                            </form>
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
<script>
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
            categorySelect.innerHTML = '<option value="" disabled selected>Select Category</option>';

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
    subcategorySelect.innerHTML = '<option value="" disabled selected>Select Subcategory</option>';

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
function fetchCityDetails() {
    fetch('/api/get_city_details')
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
    districtSelect.innerHTML = '<option value="" disabled selected>Select District</option>'; // Clear any existing options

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
    talukaSelect.innerHTML = '<option value="" disabled selected>Select Taluka</option>';
    document.getElementById('c_area').innerHTML = '<option value="" disabled selected>Select Area</option>';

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
    areaSelect.innerHTML = '<option value="" disabled selected>Select Area</option>';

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
    let formData = new FormData(this);

    // Create a new object to store mapped data
    let mappedData = {
        category: formData.get('c_category'),
        subcategory: formData.get('c_subcategory'),
        complainant_name: formData.get('c_name'),
        mobile_no: formData.get('c_contact'),
        location: formData.get('c_address'),
        consumer_no: formData.get('c_no'),
        description: formData.get('c_description'),
        district: formData.get('c_district'),
        taluka: formData.get('c_taluka'),
        area: formData.get('c_area'),
        complaint_source: complaintSource,
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    // Send the data to your API using fetch
    fetch('/api/register_complaint', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(mappedData),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // Display the success message with the complaint number
            window.location.href = '/dashboard';
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});

</script>

@endsection