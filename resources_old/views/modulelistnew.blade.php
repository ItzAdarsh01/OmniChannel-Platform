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
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Modules')}}</h1>
                <!-- <a href="{{ url('/dashboard/addmodules') }}" class="btn btn-primary">Add Module</a> -->
            </div>
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Modules')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.Module Name')}}</th>
                                    <th>{{__('messages.Module Description')}}</th>
                                    @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                    <th>{{__('messages.Action')}}</th>
                                @endif  
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($modules as $module)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $module->module_name }}</td>
                                        <td>{{ $module->module_description }}</td>
                                        @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                        <td>
                                            <!-- Edit Button -->
                                            <!-- Check if the user has permission to edit -->
                                            @if($userPermission && $userPermission->edit == 1)
                                            <a href="{{ route('module.edit', $module->id) }}" class="btn btn-success btn-sm">Edit</a>
                                            @endif
                                            
                                            <!-- Delete Button -->
                                             <!-- Check if the user has permission to delete -->
                                            @if($userPermission && $userPermission->delete == 1)
                                            <form action="{{ route('module.destroy', $module->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this module?')">Delete</button>
                                            </form>
                                            @endif
                        
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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