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
            <h1 class="h3 mb-4 text-gray-800">{{__('messages.Add Modules')}}</h1>
            {{-- {{print_r(session()->all());}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
                @else
            <p>No session found!</p>
            @endif --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Module Form')}}</h6>
                        </div>
                        <div class="card-body">
                            @if($canAddModule)
                            <form action="{{ url('/dashboard/addmodules') }}" method="POST">
                                @csrf
                                <!-- Module Name -->
                                <div class="form-group">
                                    <label for="module_name">{{__('messages.Module Name')}}</label>
                                    <input type="text" class="form-control" id="module_name" name="module_name" required>
                                </div>
        
                                <!-- Module Description -->
                                <div class="form-group">
                                    <label for="module_description">{{__('messages.Module Description')}}</label>
                                    <textarea class="form-control" id="module_description" name="module_description" rows="3" required></textarea>
                                </div>


                                 <!-- Dropdown for Modules -->
                                <div class="form-group">
                                    <label for="existing_module">{{__('messages.Select Existing Module')}}</label>
                                    <select class="form-control" id="existing_module" name="existing_module">
                                        <option value="">{{__('messages.Select a Module')}}</option>
                                        @foreach($modules as $module)
                                            <option value="{{ $module->id }}">{{ $module->module_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
        
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">Save Module</button>
                            </form>
                            @else
                            <div class="alert alert-danger">
                            You do not have permission to add a module.
                            </div>
                            @endif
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