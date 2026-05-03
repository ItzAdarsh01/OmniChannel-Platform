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
    <h1 class="h3 mb-4 text-gray-800">Type Of Complaint Manage</h1>

    <div class="row">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        <!-- Left Side: Form -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Type Of Complaint Form</h6>
                </div>
                <div class="card-body">
                    <form action="{{ url('/dashboard/typeofcomplaint-manage') }}" method="POST">
                        @csrf
                        @if(isset($edit))
                            <input type="hidden" name="id" value="{{ $edit->id }}">
                        @endif
                        <div class="form-group">
                            <label for="name">Type Of Complaint Name</label>
                            <input type="text" class="form-control" id="name_en" name="name_en"
                            value="{{ isset($edit) ? $edit->name_en : old('name_en') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="name_gu">Type Of Complaint Name (Gujarati)</label>
                            <input type="text" class="form-control" id="name_gu" name="name_gu" 
                            value="{{ isset($edit) ? $edit->name_gu : old('name_gu') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="icon_name">Icon Name</label>
                            <input type="text" class="form-control" id="icon_name" name="icon_name" 
                            value="{{ isset($edit) ? $edit->icon_name : old('icon_name') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side: Table -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Type Of Complaint List</h6>
                </div>
                <div class="card-body">
                    @if(isset($list) && $list->count())
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Gujarati</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $cat)
                                    <tr>
                                        <td>{{ $cat->id }}</td>
                                        <td>{{ $cat->name_en }}</td>
                                        <td>{{ $cat->name_gu }}</td>
                                        <td>
                                            <a href="?edit={{ $cat->id }}" class="btn btn-sm btn-info">Edit</a>
                                            {{-- Optional delete --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No categories found.</p>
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