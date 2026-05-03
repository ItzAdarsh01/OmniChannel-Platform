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
            <h1 class="h3 mb-4 text-gray-800">{{__('messages.Profile')}}</h1>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Update Profile')}} ( Send Code -> Verify Code -> Update Profile)</h6>
                        </div>
                        <div class="card-body">
                            
                            <form  id="profileForm">
                                @csrf
                                <!-- User Name -->
                                <div class="form-group">
                                    <label for="name">{{__('messages.User Name')}}</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}"  disabled style="max-width: 420px;">
                                </div>
        
                               <!-- Email -->
                                <div class="form-group">
                                    <label for="email">{{__('messages.Email ID')}}</label>
                                    <div class="d-flex align-items-center">
                                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" disabled required style="max-width: 300px;">
                                        <button type="button" class="btn btn-sm btn-link" id="editEmailBtn">
                                             Edit
                                        </button>
                                        <button type="button" id="sendEmailCodeBtn" class="btn btn-outline-primary ms-2 ml-4" style="display:none;">Send Code</button>
                                    </div>
                                    <div id="emailVerificationSection" class="mt-2" style="display:none;">
                                        <input type="text" id="emailVerificationCode" placeholder="Enter code" class="form-control" style="max-width: 200px; display:inline-block;">
                                        <button type="button" id="verifyEmailCodeBtn" class="btn btn-success ms-2">Verify Code</button>
                                    </div>
                                </div>


                                <!-- Mobile Number -->
                                <div class="form-group">
                                    <label for="mobile_no">{{ __('messages.Mobile Number') }}</label>
                                    <div class="d-flex align-items-center">
                                        <input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ $user->mobile_no }}" disabled required style="max-width: 300px;">
                                        <button type="button" class="btn btn-sm btn-link" id="editMobileBtn">
                                            Edit
                                        </button>
                                        <button type="button" id="sendMobileCodeBtn" class="btn btn-outline-primary ms-2 ml-4" style="display:none;">Send Code</button>
                                    </div>
                                    <div id="mobileVerificationSection" class="mt-2" style="display:none;">
                                        <input type="text" id="mobileVerificationCode" placeholder="Enter code" class="form-control" style="max-width: 200px; display:inline-block;">
                                        <button type="button" id="verifyMobileCodeBtn" class="btn btn-success ms-2">Verify Code</button>
                                    </div>
                                </div>

                                <!-- Vehicle No -->
                                @if(Auth::user()->role_id == '11')
                                    <div class="form-group">
                                        <label for="vehicle_no">{{ __('messages.Vehicle No') }}</label>
                                        <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" value="{{ $user->vehicle_no }}" style="max-width: 300px;">
                                    </div>
                                @endif

        
                                @if(Auth::user()->role_id == '11')
                                <!-- Submit Button -->
                                    <button type="submit" id="updateProfileBtn" class="btn btn-primary">{{__('messages.Update Profile')}}</button>
                                @endif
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
{{-- <script>
document.addEventListener('DOMContentLoaded', function () {
    const user = JSON.parse(localStorage.getItem('user'));

    if (user) {
        const emailMissing = !user.email || user.email.trim() === "";
        const mobileMissing = !user.mobile_no || user.mobile_no.trim() === "";

        if (emailMissing || mobileMissing) {
            const sidebar = document.getElementById('accordionSidebar');
            if (sidebar) {
                sidebar.style.pointerEvents = 'none';  // Disable clicking
                sidebar.style.opacity = '0.5';         // Visual feedback
            }

            // Optionally show a message
            const warning = document.createElement('div');
            warning.innerText = "⚠ Please complete your profile by entering email-id and mobile_no to access the menu.";
            warning.style.color = 'red';
            warning.style.padding = '10px';
            warning.style.textAlign = 'center';
            document.body.prepend(warning);
        }
    }
});
</script> --}}

<script>
document.addEventListener('DOMContentLoaded', function () {
    let emailVerified = false;
    let mobileVerified = false;

    const updateBtn = document.getElementById('updateProfileBtn');

    const emailInput = document.getElementById('email');
    const mobileInput = document.getElementById('mobile_no');

    const sendEmailCodeBtn = document.getElementById('sendEmailCodeBtn');
    const emailVerificationSection = document.getElementById('emailVerificationSection');
    const emailVerificationCodeInput = document.getElementById('emailVerificationCode');
    const verifyEmailCodeBtn = document.getElementById('verifyEmailCodeBtn');

    const sendMobileCodeBtn = document.getElementById('sendMobileCodeBtn');
    const mobileVerificationSection = document.getElementById('mobileVerificationSection');
    const mobileVerificationCodeInput = document.getElementById('mobileVerificationCode');
    const verifyMobileCodeBtn = document.getElementById('verifyMobileCodeBtn');

    // Enable Email Input & Show Send Code Button
    document.getElementById('editEmailBtn').addEventListener('click', () => {
        emailInput.disabled = false;
        sendEmailCodeBtn.style.display = 'inline-block';
    });

    // Enable Mobile Input & Show Send Code Button
    document.getElementById('editMobileBtn').addEventListener('click', () => {
        mobileInput.disabled = false;
        sendMobileCodeBtn.style.display = 'inline-block';
    });
    
    // Function to check if either email or mobile is verified
    function checkEnableUpdate() {
        updateBtn.disabled = !(emailVerified || mobileVerified);
    }

    function ButtonWithLoader(button) {
    // button.disabled = true;
    const originalText = button.innerHTML;
    button.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...`;
    
    setTimeout(() => {
        button.disabled = true;
        button.innerHTML = originalText;
    }, 2000);
}


    // Send Email Code
    sendEmailCodeBtn.addEventListener('click', () => {
        const email = emailInput.value.trim();
        if (!email) {
            toastr.error('Please enter an email to send code.');
            return;
        }

        ButtonWithLoader(sendEmailCodeBtn);  // loader

        fetch('/api/send-email-verification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ email }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                toastr.success('Verification code sent to email.');
                emailVerificationSection.style.display = 'flex';
                sendEmailCodeBtn.disabled = true;
            } else {
                toastr.error(data.message || 'Failed to send verification email.');
            }
        })
        .catch(() => toastr.error('Network error while sending email code.'));
    });

    // Verify Email Code
    verifyEmailCodeBtn.addEventListener('click', () => {
        const email = emailInput.value.trim();
        const code = emailVerificationCodeInput.value.trim();

        if (!code) {
            toastr.error('Please enter the verification code.');
            return;
        }

        fetch('/api/verify-email-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ email, code }),
        })
        .then(res => {
            if (res.ok) return res.json();
            else throw new Error('Invalid code');
        })
        .then(data => {
            console.log(data);
            if (data.verified) {
                emailVerified = true;
                toastr.success('Email verified successfully.');
                emailVerificationSection.style.display = 'none';
                sendEmailCodeBtn.style.display = 'none';
                emailInput.readOnly = true;
                // sendEmailCodeBtn.disabled = true;
                // checkEnableUpdate();
            } else {
                toastr.error('Invalid verification code.');
            }
        })
        .catch(() => toastr.error('Invalid verification code.'));
    });

    // Send Mobile Code
    sendMobileCodeBtn.addEventListener('click', () => {
        const mobile_no = mobileInput.value.trim();
        if (!mobile_no) {
            toastr.error('Please enter a mobile number to send code.');
            return;
        }

        ButtonWithLoader(sendMobileCodeBtn);  // loader

        fetch('/api/send-sms-verification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ mobile_no }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                toastr.success('Verification code sent to mobile.');
                mobileVerificationSection.style.display = 'flex';
                sendMobileCodeBtn.disabled = true;
            } else {
                toastr.error(data.message || 'Failed to send verification SMS.');
            }
        })
        .catch(errData => {
    if (errData && errData.message) {
        toastr.error(errData.message);
    } else {
        toastr.error('Network error while sending mobile code.');
    }
    });
});

    // Verify Mobile Code
    verifyMobileCodeBtn.addEventListener('click', () => {
        const mobile_no = mobileInput.value.trim();
        const code = mobileVerificationCodeInput.value.trim();

        if (!code) {
            toastr.error('Please enter the verification code.');
            return;
        }

        fetch('/api/verify-sms-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ mobile_no, code }),
        })
        .then(res => {
            if (res.ok) return res.json();
            else throw new Error('Invalid code');
        })
        .then(data => {
            if (data.verified) {
                mobileVerified = true;
                toastr.success('Mobile number verified successfully.');
                mobileVerificationSection.style.display = 'none';
                sendMobileCodeBtn.style.display = 'none';
                mobileInput.readOnly = true;
                // sendMobileCodeBtn.disabled = true;
                // checkEnableUpdate();
            } else {
                toastr.error('Invalid verification code.');
            }
        })
        .catch(() => toastr.error('Invalid verification code.'));
    });

    // updateBtn.disabled = true;

    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        $('#email').prop('disabled', false);
        $('#mobile_no').prop('disabled', false);
        // if (updateBtn.disabled) {
        //     toastr.error('Please verify email or mobile number before updating.');
        //     return;
        // }
        $.ajax({
            url: '/api/profile/update',
            type: 'PUT',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                toastr.success(response.message, null, { timeOut: 3000, extendedTimeOut: 1000 });
                // window.location.href = "/dashboard";
                 setTimeout(function() {
                        window.location.href = "/dashboard";
                        }, 2000);  // 2000 milliseconds = 2 seconds
                    },
            error: function(err) {
            let errors = err.responseJSON.errors;

            if (errors) {
                
                Object.keys(errors).forEach(function(key) {
                    toastr.error(errors[key][0]); // first message of each field
                });

            } else {
                toastr.error('Something went wrong');
            }

            console.log(err.responseJSON.errors); // for debugging
        }

        });
    });

    });
</script>
@endsection