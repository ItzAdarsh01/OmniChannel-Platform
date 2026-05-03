@extends('main')
 <link href="{{asset('css/dataTables.dataTables.css')}}" rel="stylesheet">
 <link href="{{asset('css/buttons.dataTables.css')}}" rel="stylesheet">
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
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Users')}}</h1>
                <!-- Check if the user has permission to add -->
                @if($userPermission && $userPermission->add == 1)
                <a href="{{ route('user.add') }}" class="btn btn-primary">{{__('messages.Add Users')}}</a>
                @endif
                
            </div>
            
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Users')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="userTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>{{__('messages.S.No')}}</th>
                                    <th>{{__('messages.User Name')}}</th>
                                    <th>{{__('messages.User Email')}}</th>
                                    <th>{{__('messages.Role')}}</th>
                                    <th>Status</th>
                                    <!-- <th>Locked</th> -->
                                    <th>{{__('messages.Action')}}</th>
                                    
                                </tr>
                            </thead>
                            <tbody id="user-list">
                                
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
    <script src="{{asset('js/dataTables.js')}}"></script>
    <script src="{{asset('js/dataTables.buttons.js')}}"></script>
    <script src="{{asset('js/buttons.dataTables.js')}}"></script>
    <script src="{{asset('js/jszip.min.js')}}"></script>
    <script src="{{asset('js/pdfmake.min.js')}}"></script>
    <script src="{{asset('js/vfs_fonts.js')}}"></script>
    <script src="{{asset('js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('js/buttons.print.min.js')}}"></script>
    <script src="{{asset('js/custom.js')}}"></script>

    <script>
        
        $(document).ready(function () {
            $.ajax({
                url: '/api/users', 
                type: 'GET',
                success: function (response) {
                    //console.log('Users:', response.data);
                    const users = response.data; 
                    let userListHTML = '';
                    users.forEach(function (user, index) {
                        // Conditionally check permissions before rendering the buttons
                    let editButton = '';
                    let deleteButton = '';
                    let permissionButton = '';

                    // Check if the user has permission to edit
                    if({{ $userPermission->edit ?? 0 }} == 1) {
                        editButton = `<a href="users/edit/${user.id}" class="btn btn-success btn-sm">Edit</a>`;
                    }

                    // Check if the user has permission to delete
                    if({{ $userPermission->delete ?? 0 }} == 1) {
                        deleteButton = `<button class="btn btn-danger btn-sm delete-user" data-user-id="${user.id}" onclick="deleteUser(${user.id})">Delete</button>`;
                    }

                    // Check if the user has access to permissions button

                    if({{ $userPermission->edit ?? 0 }} == 1) {
                        permissionButton = `<a href="users/permissions/${user.id}" class="btn btn-warning btn-sm">Permissions</a>`;
                    }
                        userListHTML += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${user.name}</td>
                                <td>${user.email ? user.email : 'N/A'}</td>
                                <td>${user.role ? user.role.role : 'N/A'}</td> 
                                <td>
                                    <button 
                                        class="btn btn-sm ${user.status == 1 ? 'btn-success' : 'btn-secondary'} toggle-status" 
                                        data-user-id="${user.id}" 
                                        data-current-status="${user.status}">
                                        ${user.status == 1 ? 'Active' : 'Inactive'}
                                    </button>
                                </td>

                                <td>
                                    <div class="d-flex">
                                    <!-- You can add edit or delete buttons here -->
                                    ${editButton} 
                                    ${deleteButton} 
                                    ${permissionButton}
                                    </div>
                                </td>
                            </tr>
                        `;
                    });

                    $('#user-list').html(userListHTML);
                        new DataTable('#userTable', {
                        layout: {
                            topStart: {
                                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                                pageLength: 50 // Default page length
                            }
                        },
                        });
                },
                error: function (error) {
                    console.error('There was an error fetching the users!', error);
                }
            });

            

        });
        
    </script>

    <script>
        // Set up CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Get CSRF token from the meta tag
            }
        });

    function deleteUser(userId) {

    if (confirm('Are you sure you want to delete this user?')) {
        $.ajax({
            url: `/api/deleteuser/${userId}`,
            type: 'DELETE',
            success: function(response) {
                location.reload(); // Refresh the user list after deletion
            },
            error: function(xhr, status, error) {
                console.error('Error deleting user:', error);
                alert('An error occurred while deleting the user.');
            }
        });
    }
}

$(document).on('click', '.toggle-status', function () {
    const button = $(this);
    const userId = button.data('user-id');
    const currentStatus = button.data('current-status');
    const newStatus = currentStatus == 1 ? 0 : 1;

    if (!confirm(`Are you sure you want to change status to ${newStatus == 1 ? 'Active' : 'Inactive'}?`)) return;

    $.ajax({
        url: `/api/users/${userId}/toggle-status`,
        type: 'POST',
        data: { status: newStatus },
        success: function (response) {
            // Update button text and class
            button.text(newStatus == 1 ? 'Active' : 'Inactive');
            button.data('current-status', newStatus);

            if (newStatus == 1) {
                button.removeClass('btn-secondary').addClass('btn-success');
            } else {
                button.removeClass('btn-success').addClass('btn-secondary');
            }
        },
        error: function () {
            alert('Failed to update status.');
        }
    });
});

$(document).on('click', '.toggle-lock-status', function () {
    const button = $(this);
    const userId = button.data('user-id');
    const currentLockStatus = button.data('current-lock-status');
    const newStatus = currentLockStatus == 0 ? 1 : 0;

    if (!confirm(`Do you really want to ${newStatus == 1 ? 'Lock' : 'Unlock'}?`)) return;
    console.log(newStatus);

    $.ajax({
        url: `/api/users/${userId}/toggle-lock-status`,
        type: 'POST',
        data: { lock_status: newStatus },
        success: function (response) {
            // Update button text and class
            button.text(newStatus == 1 ? 'Yes' : 'No');
            button.data('current-lock-status', newStatus);

            if (newStatus == 1) {
                button.removeClass('btn-secondary').addClass('btn-success');
            } else {
                button.removeClass('btn-success').addClass('btn-secondary');
            }
        },
        error: function () {
            alert('Failed to update status.');
        }
    });
});

</script>
@endsection
