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
            <h1 class="h3 mb-4 text-gray-800">{{__('messages.Change Password')}}</h1>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            
                            <form  id="changePasswordForm">
                                @csrf
                                
                                <!-- Old Password -->
                                <div class="form-group">
                                    <label for="old_password">{{ __('messages.Old Password') }}</label>
                                    <input type="password" class="form-control" name="old_password">
                                </div>

                                <!--New Password -->
                                <div class="form-group">
                                    <label for="password">{{__('messages.New Password')}}</label>
                                    <input type="password" class="form-control" name="password" value="">
                                </div>

        
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">{{__('messages.Change Password')}}</button>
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

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
//     $('form').on('submit', function(e) {
//     const vehicleNo = $('input[name="vehicle_no"]').val();
//     const vehiclePattern = /^[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}$/;

//     if (vehicleNo && !vehiclePattern.test(vehicleNo)) {
//         e.preventDefault();
//         alert('Invalid Vehicle Number Format. Eg: AB32AB1234');
//         return false;
//     }
// });

    $('#changePasswordForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/api/change_password',
            type: 'PUT',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                toastr.success(response.message);
                window.location.href = "/dashboard"; // dashboard par redirect
            },
            error: function(err) {
            let errors = err.responseJSON.errors;

            if (errors) {
                
                Object.keys(errors).forEach(function(key) {
                    toastr.error(errors[key][0]); // first message of each field
                });

            }
            else if (err.status === 429 && err.responseJSON.message) {
                // Rate limit error
                toastr.error(err.responseJSON.message);
            } else {
                toastr.error('Something went wrong');
            }

            console.log(err.responseJSON.errors); // for debugging
        }

        });
    });
</script>
@endsection