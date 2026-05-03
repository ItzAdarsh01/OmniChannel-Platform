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
    <h1 class="h3 mb-4 text-gray-800">Sub Category Manage</h1>

    <div class="row">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        <!-- Left Side: Form -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sub Category Form</h6>
                </div>
                <div class="card-body">
                    <form action="{{ url('/dashboard/subcategory-manage') }}" method="POST">
                        @csrf
                        @if(isset($editCategory))
                            <input type="hidden" name="id" value="{{ $editCategory->id }}">
                        @endif
                        <div class="form-group">
                            <label for="name">Select Category</label>
                            <select class="form-control" name="parent_id" required>
                                <option value="">Select Category</option>
                                @foreach($Catlist as $data)
                                <option value="{{ $data->id }}" 
                                    {{ isset($editCategory) && $data->id == $editCategory->parent_id ? 'selected' : '' }}>
                                    {{ $data->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Sub Category Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                            value="{{ isset($editCategory) ? $editCategory->name : old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="gujarati_name">Sub Category Name (Gujarati)</label>
                            <input type="text" class="form-control" id="gujarati_name" name="gujarati_name" 
                            value="{{ isset($editCategory) ? $editCategory->gujarati_name : old('gujarati_name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="icon">Category Icon</label>
                            <input type="text" class="form-control" id="icon" name="icon" 
                            value="{{ isset($editCategory) ? $editCategory->icon : old('icon') }}" required>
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
                    <h6 class="m-0 font-weight-bold text-primary">Category List</h6>
                </div>
                <div class="card-body">
                    @if(isset($categories) && $categories->count())
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Gujarati</th>
                                    <!-- <th>Icon</th> -->
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                    <tr>
                                        <td>{{ $cat->id }}</td>
                                        <td>{{ $cat->name }}</td>
                                        <td>{{ $cat->gujarati_name }}</td>
                                        <!-- <td>{{ $cat->icon }}</td> -->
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