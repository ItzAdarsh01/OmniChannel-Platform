@extends('main')

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Add DGVCL User')}}</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Add DGVCL User Details')}}</h6>
                </div>
                <div class="card-body">
                    <form id="create-user-form">
                        @csrf
                        <div class  = "row">
                        <div class="col-md-4">
                                <div class="form-group">
                                    <label for="officer_type">{{__('messages.Select Officer Type')}}</label>
                                    <select class="form-control form-group" name="officer_type" id="officer_type" class="form-select">
                                        <option value="">Select Role</option>
                                        <option value="1">Circle Officer</option>
                                        <option value="2">Division Officer</option>
                                        <option value="3">Sub Division Officer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="honame">{{__('messages.HO Name')}}</label><span style="color:red;">*</span>
                                    <select name="honame" id="honame" class="form-control">
                                        <option value="">{{__('messages.Select HO Name')}}</option>
                                    </select>
                                </div>
                            </div>
            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="coname">{{__('messages.CO Name')}}</label><span style="color:red;">*</span>
                                    <select name="coname" id="coname" class="form-control">
                                        <option value="">{{__('messages.Select CO Name')}}</option>
                                    </select>
                                </div>
                            </div>
            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="doname">{{__('messages.DO Name')}}</label><span style="color:red;">*</span>
                                    <select name="doname" id="doname" class="form-control">
                                        <option value="">{{__('messages.Select DO Name')}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
            
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sdoname">{{__('messages.SDO Name')}}</label><span style="color:red;">*</span>
                                    <select name="sdoname" id="sdoname" class="form-control">
                                        <option value="">{{__('messages.Select SDO Name')}}</option>
                                    </select>
                                </div>
                            </div>

                            
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{__('messages.User Name')}}: <span style="color:red;">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                            </div>
    
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email">{{__('messages.User Email')}}:</label>
                                    <input type="email" id="email" name="email" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="role_id">{{__('messages.Role')}} <span style="color:red;">*</span></label>
                                    <select class="form-control form-group" name="role_id" id="role_id" class="form-select">
                                        <option value="">Select Role</option>
                                        <option value="9">Billing</option>
                                        <option value="10">Technical</option>
                                        <option value="11">FRT</option>
                                        <option value="8">FAULT CENTER</option> 
                                        <option value="13">Reporting User</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="password">{{__('messages.Password')}}: <span style="color:red;">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name">{{__('messages.Vehicle No')}}:</label>
                            <input type="text" id="vehicle_no" name="vehicle_no" class="form-control">
                        </div>
                    </div>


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
    $(document).ready(function(){
         // Load HO Names
         $.get("/api/get-ho-names", function(data){
            $.each(data, function(ho_code, ho_name) {
        // Create an <option> element with ho_code as value and ho_name as text
        $('#honame').append(`<option value="${ho_code}">${ho_name}</option>`);
    });
        });

        // Load CO Names on HO selection
        $('#honame').change(function(){
            $('#coname').empty().append('<option value="">{{__('messages.Select CO Name')}}</option>');
            $.get("/api/get-co-names/" + $(this).val(), function(data){
                $.each(data, function(co_code, co_name) {
            // Append an option with co_code as value and co_name as the displayed text
            $('#coname').append(`<option value="${co_code}">${co_name}</option>`);
        });
        });
        });

        // Load DO Names on CO selection
        $('#coname').change(function(){
            $('#doname').empty().append('<option value="">{{__('messages.Select DO Name')}}</option>');
            $.get("/api/get-do-names/" + $(this).val(), function(data){
                $.each(data, function(do_code, do_name) {
            // Append an option with do_code as value and do_name as the displayed text
            $('#doname').append(`<option value="${do_code}">${do_name}</option>`);
        });
            });
        });

        // Load SDO Names on DO selection
        $('#doname').change(function(){
            $('#sdoname').empty().append('<option value="">{{__('messages.Select SDO Name')}}</option>');
            $.get("/api/get-sdo-names/" + $(this).val(), function(data){
                $.each(data, function(sdo_code, sdo_name) {
            // Append an option with sdo_code as value and sdo_name as the displayed text
            $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
        });
        });
        });

        // Load Districts on SDO selection
        $('#sdoname').change(function(){
            $('#district').empty().append('<option value="">Select District</option>');
            $.get("/api/get-districts/" + $(this).val(), function(data){
                $('#district').append($.map(data, function(name){ return `<option value="${name}">${name}</option>`; }));
            });
        });
    });
</script>

<script>
$(document).ready(function () {

    $('#officer_type').change(function() {
    const officerType = $(this).val();
    
     // Reset required
    $('#honame, #coname, #doname, #sdoname').prop('required', false);
    // Hide all dropdowns initially
    $('#honame').closest('.form-group').parent().hide();
    $('#coname').closest('.form-group').parent().hide();
    $('#doname').closest('.form-group').parent().hide();
    $('#sdoname').closest('.form-group').parent().hide();
    $('#vehicle_no').closest('.form-group').parent().hide();

    // Show dropdowns based on officerType
    if (officerType == '1') {
        $('#honame').closest('.form-group').parent().show();
        $('#coname').closest('.form-group').parent().show();
        $('#honame').prop('required', true);
        $('#coname').prop('required', true);
    } else if (officerType == '2') {
        $('#honame').closest('.form-group').parent().show();
        $('#coname').closest('.form-group').parent().show();
        $('#doname').closest('.form-group').parent().show();
        $('#honame').prop('required', true);
        $('#coname').prop('required', true);
        $('#doname').prop('required', true);
    } else if (officerType == '3') {
        $('#honame').closest('.form-group').parent().show();
        $('#coname').closest('.form-group').parent().show();
        $('#doname').closest('.form-group').parent().show();
        $('#sdoname').closest('.form-group').parent().show();
        $('#honame').prop('required', true);
        $('#coname').prop('required', true);
        $('#doname').prop('required', true);
        $('#sdoname').prop('required', true);
    }
});

$('#role_id').change(function() {
    if ($('#role_id').val() == '11') {
        $('#vehicle_no').closest('.form-group').parent().show();
    } else {
        $('#vehicle_no').closest('.form-group').parent().hide();
    }
});

// Trigger change once on page load to apply initial visibility
$('#officer_type').trigger('change');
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
            password: $('#password').val(),
            role_id: $('#role_id').val(),  
            honame: $('#honame').val(),    
            coname: $('#coname').val(),    
            doname: $('#doname').val(),    
            sdoname: $('#sdoname').val() ,
            vehicle_no: $('#vehicle_no').val(),
        };

        $.ajax({
            url: '/api/get_dgvcluserdetails',  // The route to your API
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
            if (errors.role_id) errorMessage += `Message: ${errors.role_id[0]}\n`;
            if (errors.vehicle_no) errorMessage += `Message: ${errors.vehicle_no[0]}\n`;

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