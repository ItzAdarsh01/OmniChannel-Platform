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
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.dashboard')}}</h1>
                
            </div>

            <!-- Content Row -->
            <div class="row">

                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-3 col-md-4 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        {{__('messages.Today Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTodayComplaint }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests Card Example -->
                <div class="col-xl-3 col-md-4 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        {{__('messages.Total Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalComplaint }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-comments fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        {{__('messages.Assigned Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAssignedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        {{__('messages.Enquiries Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEnquiriesComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Category Wise Complaints')}}:</h1>
            </div>
            <!-- Content Row -->
            <div class="row">
                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <a href="{{ route('category-sdo') }}?cat=Voltage Related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{ __('messages.Voltage Related Complaint') }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">
                                        {{ $voltageRelatedComplaint ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Supply Failure Related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Supply Failure Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $supplyFailureRelatedComplaint ?? '' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests Card Example -->
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Transformer related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Transformer Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $transformerRelatedComplaint ??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-comments fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=CTPT related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.CTPT Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $ctptRelatedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Line related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Line Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $lineRelatedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Pole related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Pole Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $poleRelatedComplaint??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Service connection related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Service Connection Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $serviceConnectionRelatedComplaint??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-comments fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Billing related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Billing Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $billingRelatedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Meter related" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Meter Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $meterRelatedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=New connection" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.New Connection Related')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $newConnectionRelatedComplaint??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Disconnection or not in use" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Disconnection Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $disconnectionRelatedComplaint??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-comments fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Attribute change" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Attribute Change Related Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $attributeChangeRelatedComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                

            </div>

            <div class="row">

                <!-- Earnings (Monthly) Card Example -->
               

                <!-- Pending Requests Card Example -->
                
                
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Single Click Complaint" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Single Click Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $singleClickComplaint??'' }}</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                    <a href="{{ route('category-sdo') }}?cat=Others" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        {{__('messages.Other Complaint')}}</div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:{{ route('category-sdo') }}?cat=d01469;">{{ $otherComplaint??'' }}</div>
                                </div>
                                <div class="col-auto">
                                    <!-- <i class="fas fa-calendar fa-2x text-gray-300"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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