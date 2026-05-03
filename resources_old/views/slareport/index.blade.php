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

        <div class="container-fluid position-relative">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <!-- <h1 class="h3 mb-0 text-gray-800">{{__('messages.Manage DGVCL Users')}}</h1> -->
                 <h1 class="h3 mb-0 text-gray-800">SLA Report</h1>   
            </div>
            <div id="loader" style="display:none;position: absolute;top: 0; left: 0;width: 100%; height: 100%;background: rgba(255, 255, 255, 0.7);
            z-index: 9999;display: flex;align-items: center;justify-content: center;">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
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
                        <label for="dgvcl">{{ __('messages.dgvcl') }}</label>
                        <div class="form-control" readonly>{{ __('messages.dgvcl') }}</div>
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

                    <!-- Area Type(Urban/Rural) -->

                    <div class="col-md-3 mb-3">
                        <label for="area_type">Area Type</label>
                        <select name="area_type" id="area_type" class="form-control">
                            <option value="">Select Area Type</option>
                            <option value="Urban" {{ request()->get('area_type') == '1' ? 'selected' : '' }}>Urban</option>
                            <option value="Rural" {{ request()->get('area_type') == '2' ? 'selected' : '' }}>Rural</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end gap-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> {{ __('messages.Go') }}
                        </button>
                        <button type="button" class="btn btn-secondary ml-2" onclick="excelExport()">
                                <i class="fa fa-file-excel"></i> Excel
                        </button>
                        <button type="button" class="btn btn-danger" onclick="resetFilters()" style="margin-left: 12px;">
                            <i class="fa fa-window-restore"></i> {{ __('messages.Reset') }}
                        </button>
                    </div>
                    
                </div>
            </form>

            <div class="row">
                <div class="col-md-6">
                    <canvas id="areaChart"></canvas>
                </div>
                <div class="col-md-6">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="row mt-5"> 
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-success shadow h-100 py-2"  onclick="loadCards()">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        Complaint Resolved within 2 hours
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="twoHoursClosed"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-warning shadow h-100 py-2"  onclick="loadCards()">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        Complaint Resolved outside 2 hours
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="twoHoursNotClosed"></span>
                                    </div>
                                </div>
                                <div class="col-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-primary shadow h-100 py-2" onclick="loadCards()">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        Average Delay Time <span class = "text-danger">(HH::MM::SS)<span>
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold position-relative">
                                        <div class="complain-loader loader-overlay d-none">
                                            <div class="spinner-border text-success spinner-border-sm" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <span class="complain-count" id="averageDelayTime"></span>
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
    $('#overlaysExcel').hide();
    const slaReportIndexUrl = "{{ route('slareport.index') }}";
    function excelExport() {
    const params = $('#formSubmit').serialize();
    $('#overlaysExcel').show();
    setTimeout(function () {
        window.location.href = `/export-slareport?${params}`;
        setTimeout(() => $('#overlaysExcel').hide(), 2000);
    }, 500);
}
</script>
<script src= "{{asset('js/slareport.js') }}"></script>

@endsection