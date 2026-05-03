@extends('main')

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Add Users')}}</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Add User Details')}}</h6>
                </div>
                <div class="card-body">
                    <form id="create-user-form">
                        @csrf
                        <div class="form-group">
                            <label for="name">{{__('messages.User Name')}}:</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">{{__('messages.User Email')}}:</label>
                            <input type="email" id="email" name="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="email">{{__('messages.Mobile Number')}}:</label>
                            <input type="number" id="mobile" name="mobile" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="role_id">{{__('messages.Role')}}</label>
                            <select class="form-control form-group" name="role_id" id="role_id" class="form-select">
                                <option value="">{{__('messages.Select Role')}}</option>
                                @foreach($roles as $role)   
                                    <option value="{{ $role->id }}">{{ $role->role }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="password">{{__('messages.Password')}}:</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        
                        <!-- Add other fields here as needed -->
                        <button type="submit" class="btn btn-primary">{{__('messages.Add Users')}}</button>
                        <a href="{{ route('dashboard.users') }}" class="btn btn-secondary">{{__('messages.Cancel')}}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {
    // Set up the CSRF token globally for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#create-user-form').on('submit', function (event) {
        event.preventDefault();
        
        const formData = {
            name: $('#name').val(),
            email: $('#email').val(),
            mobile: $('#mobile').val(),
            role_id: $('#role_id').val(),
            password: $('#password').val(),
        };

        //console.log(formData);

        $.ajax({
            url: '/api/users/add',  // The route to your API
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.user && response.user.id) {  // Ensure user data and id are present
                alert(response.message);  
                window.location.href = `/dashboard/users/permissions/${response.user.id}`;
            } else {
                alert('User created, but no ID returned.');
            }
            },
            error: function (xhr, status, error) {
                // Handle error
                const errors = xhr.responseJSON && xhr.responseJSON.errors; // Safely get errors object
            if (errors) {
            // Build a readable error message
            let errorMessage = '';
            if (errors.name) errorMessage += `Message: ${errors.name[0]}\n`;
            if (errors.email) errorMessage += `Message: ${errors.email[0]}\n`;
            if (errors.password) errorMessage += `Message: ${errors.password[0]}\n`;
            if (errors.mobile) errorMessage += `Message: ${errors.mobile[0]}\n`;
            if (errors.role_id) errorMessage += `Message: ${errors.role_id[0]}\n`;

            alert(errorMessage);
                } else {
                    alert('An error occurred while creating the user.');
                }
            }
        });
    });
});
</script>
@endsection