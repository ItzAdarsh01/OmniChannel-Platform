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
                <a href="{{ route('dashboard.users') }}" class="btn btn-primary">{{__('messages.Back')}}</a> 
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
                                    <th>{{__('messages.View')}}</th>
                                    <th>{{__('messages.Add')}}</th>
                                    <th>{{__('messages.Update')}}</th>
                                    <th>{{__('messages.Delete')}}</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($modules as $module)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $module->module_name }}</td>
                                    <td>{{ $module->module_description }}</td>
                                    @php
                                            // Find the permissions for the current module and user
                                            $permission = $userPermissions->where('module_id', $module->id)->first();
                                            //print_r($permission);
                                        @endphp

                                    <td><input type="checkbox" name="view_{{ $module->id }}" value="{{$module->id}}_1" {{ $permission && $permission->view ? 'checked' : '' }}></td>
                                    
                                    <td><input type="checkbox" name="add_{{ $module->id }}" value="{{$module->id}}_2" {{ $permission && $permission->add ? 'checked' : '' }}></td>
                                    
                                    <td><input type="checkbox" name="update_{{ $module->id }}" value="{{$module->id}}_3" {{ $permission && $permission->edit ? 'checked' : '' }}></td>
                                    
                                    <td><input type="checkbox" name="delete_{{ $module->id }}" value="{{$module->id}}_4" {{ $permission && $permission->delete ? 'checked' : '' }}></td>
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

@section('scripts')

<script>
    $(document).ready(function() {
        $(document).on('change', 'input[type="checkbox"]', function() {
            var userId = window.location.pathname.split('/').pop();  
            var permission = $(this).attr('name');
            var value = $(this).is(':checked') ? 1 : 0; 
            var moduleId = permission.split('_')[1];
            
        //console.log(permission);
            var permissionsData = {
                user_id: userId,
                module_id: moduleId,
                view: $('input[name="view_' + moduleId + '"]').is(':checked') ? 1 : 0,
                add: $('input[name="add_' + moduleId + '"]').is(':checked') ? 1 : 0,
                update: $('input[name="update_' + moduleId + '"]').is(':checked') ? 1 : 0,
                delete: $('input[name="delete_' + moduleId + '"]').is(':checked') ? 1 : 0
            };

           console.log(permissionsData);

            // Send data via Ajax
            $.ajax({
                url: `${userId}`,  // Your route to handle the permission update
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",  // CSRF token for protection
                    permissions: permissionsData
                },
                success: function() {
                    console.log('Permissions updated successfully');
                },
                // success: function(response) {
                //     if(response.success) {
                //         console.log('Permissions updated successfully');
                //     } else {
                //         console.log('Failed to update permissions');
                //     }
                // },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                }
            });
        });
    });
</script>

@endsection
