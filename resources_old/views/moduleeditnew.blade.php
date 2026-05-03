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
            <h1 class="h3 mb-4 text-gray-800">Edit Modules</h1>
        
            <div class="row">
                <div class="col-lg-10">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Module Form</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('module.update',$module->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <!-- Module Name -->
                                <div class="form-group">
                                    <label for="module_name">Module Name</label>
                                    <input type="text" class="form-control" id="module_name" name="module_name" value="{{ $module->module_name }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="module_name">URL/Path</label>
                                    <input type="text" class="form-control" id="module_url" name="module_url" value="{{ $module->module_url }}" required>
                                </div>
                                <!-- Module Description -->
                                <div class="form-group">
                                    <label for="module_description">Module Description</label>
                                    <textarea class="form-control" id="module_description" name="module_description" rows="3" required>{{ $module->module_description }}</textarea>
                                </div>
        
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">Update Module</button>
                            </form>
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