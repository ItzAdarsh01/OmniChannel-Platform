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
            <h1 class="h3 mb-4 text-gray-800">{{__('messages.Add Role')}}</h1>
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
                            <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Add New Role')}}</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('dashboard/role/add') }}" method="POST">
                                @csrf
                                <!-- Module Name -->
                                <div class="form-group">
                                    <label for="role">{{__('messages.Role name')}}</label>
                                    <input type="text" class="form-control" id="role" name="role" required>
                                </div>
        
                                <!-- Module Description -->
                                <div class="form-group">
                                    <label for="description">{{__('messages.Description')}}</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                </div>
        
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">{{__('messages.Add Role')}}</button>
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