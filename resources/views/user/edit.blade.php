@extends('main')

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Edit User')}}</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Edit User Details')}}</h6>
                </div>
                <div class="card-body">
                    <form id="edit-user-form">
                        <div class="form-group">
                            <label for="name">{{__('messages.User Name')}}:</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">{{__('messages.User Email')}}:</label>
                            <input type="email" id="email" name="email" class="form-control">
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
                            <input type="password" id="password" name="password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="name">{{__('messages.Vehicle No')}}:</label>
                            <input type="text" id="vehicle_no" name="vehicle_no" class="form-control">
                        </div>
                        
                        <!-- Add other fields here as needed -->
                        <button type="submit" class="btn btn-primary">{{__('messages.Update User')}}</button>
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
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script src="{{url('')}}/vendor/jquery/jquery.min.js"></script>
<script>
    $(document).ready(function() {

        $('#vehicle_no').hide();
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
        const userId = window.location.pathname.split('/').pop(); 
        $.ajax({
            url: `/api/users/${userId}`,
            method: 'GET',
            success: function(response) {
            
               // console.log(response.data.role_id);
                const user = response.data;
               
                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#role_id').val(user.role_id);
                if(user.role_id == '11') {
                    $('#vehicle_no').show();
                } else {
                    $('#vehicle_no').parent().hide();
                }
                $('#vehicle_no').val(user.vehicle_no);
                //$('#password').val(user.password);
            },
            error: function(xhr, status, error) {
                alert('There was an error fetching user data.');
            }
        });

        // Handle form submission
        $('#edit-user-form').on('submit', function(event) {
            event.preventDefault();
            // Prepare the data to be updated
            const updatedUserData = {
                name: $('#name').val(),
                email: $('#email').val(),
                role_id: $('#role_id').val(),
                password: $('#password').val(),
                vehicle_no: $('#vehicle_no').val()
            };
            //console.log(updatedUserData);

            // Send PUT request to update the user data
            $.ajax({
                url: `/api/users/${userId}`,
                method: 'PUT',
                data: updatedUserData,
                success: function(response) {
                    alert('User updated successfully!');
                    window.location.href = '{{ route('dashboard.users') }}'; 
                },
                error: function(xhr, status, error) {
                    //console.error('Error updating user data:', error);
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (let field in errors)
                    {
                        if (errors.hasOwnProperty(field)) {
                            errors[field].forEach(function(message) {
                                errorMessages += message + '\n';
                            });
                        }
                    }
                     alert(errorMessages);
                }
            });
        });
    });
</script>