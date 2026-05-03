@extends('main') {{-- your SB admin layout file --}}

@section('dynamic_page')

<!-- Hidden input -->
<input type="hidden" id="urlListData" data-info="">

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Form Builder</h1>

    <!-- Card -->
    <div class="card shadow mb-4">

        <div class="card-body">

            <!-- Form Name -->
            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-bold">
                    Form Name <span class="text-danger">*</span>
                </label>
                <div class="col-md-6">
                    <input type="text" 
                           class="form-control form_name" 
                           name="form_name" 
                           id="form_name" 
                           required>
                </div>
            </div>

            <!-- Form Builder -->
            <div class="mt-4">
                <div id="fb-editor"></div>
            </div>

        </div>
    </div>

</div>

@endsection


@section('scripts')

@endsection