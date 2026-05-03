@extends('main')
@section('dynamic_page')
<style>
    .section {
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 10px;
      text-align: center;
      font-weight: 500;
    }
    .feedback-bar {
      background-color: #ccc;
      height: 20px;
      border-radius: 5px;
      margin-bottom: 6px;
    }
    .label-small {
      font-size: 12px;
    }
  </style>
  
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-md-6"><input type="date" class="form-control" placeholder="From Date"></div>
                <div class="col-md-6"><input type="date" class="form-control" placeholder="To Date"></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3"><input type="text" class="form-control" placeholder="DGVCL"></div>
                <div class="col-md-3"><input type="text" class="form-control" placeholder="Circle"></div>
                <div class="col-md-3"><input type="text" class="form-control" placeholder="Division"></div>
                <div class="col-md-3"><input type="text" class="form-control" placeholder="Sub-Division"></div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6"><input type="text" class="form-control" placeholder="Complain Category"></div>
                <div class="col-md-6"><input type="text" class="form-control" placeholder="Complain Sub-Category"></div>
            </div>

            <!-- Complaint Status Buttons -->
            <div class="row mb-3 text-center">
                <div class="col-md-3"><div class="section">Complain Register</div></div>
                <div class="col-md-3"><div class="section">Complain Assigned</div></div>
                <div class="col-md-3"><div class="section">Pending to Assign</div></div>
                <div class="col-md-3"><div class="section">Complain Resolved</div></div>
            </div>

            <div class="row mb-3 text-center">
                <div class="col-md-3"><div class="section">Pending to Resolve</div></div>
                <div class="col-md-3"><div class="section">Complain Closed</div></div>
                <div class="col-md-3"><div class="section">Pending to Close</div></div>
                <div class="col-md-3">
                <div class="section">
                    <strong>Feedback Review (Rating)</strong>
                    <div class="d-flex align-items-center mt-2">
                    <div class="me-2">5 ★</div>
                    <div class="feedback-bar w-75"></div>
                    </div>
                    <div class="d-flex align-items-center">
                    <div class="me-2">4 ★</div>
                    <div class="feedback-bar w-75"></div>
                    </div>
                    <div class="d-flex align-items-center">
                    <div class="me-2">3 ★</div>
                    <div class="feedback-bar w-75"></div>
                    </div>
                    <div class="d-flex align-items-center">
                    <div class="me-2">2 ★</div>
                    <div class="feedback-bar w-75"></div>
                    </div>
                    <div class="d-flex align-items-center">
                    <div class="me-2">1 ★</div>
                    <div class="feedback-bar w-75"></div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
@endsection