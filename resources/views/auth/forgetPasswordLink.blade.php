<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}">
    <title>DGVCL</title>
    <!-- Custom fonts for this template-->
    <link href="{{url('')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"> --}}
    <!-- Custom styles for this template-->
    <!-- <link href="{{url('')}}/css/sb-admin-2.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        #forgotTab {
            display: none; /* Hide div on page load */
        }
    </style>
</head>
<body class="bg-gradient-primary">
<div class="login">
    <div class="loginLeft-sec">
        <img src="{{ asset('images/login.jpg') }}" alt="Login Image">
    </div>
    <div class="loginRight-sec text-center">
        <div class="login-content">
            <div class="login-logo custom-margin-left">
                <img src="{{ asset('images/login-logo.jpg') }}" alt="Login Logo">
            </div>
            <div class="LoginTab">
                <div class="login-heading">
                    <p style="font-size:19px;">Forgot Password? (પાસવર્ડ ભૂલી ગયા છો?)</p>
                </div>                                 
                <div class="tab-content" id="myTabContent">
                    <form id="forgotPasswordForm" method="POST">
                        @csrf
                        <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="form-group">
                                <input type="hidden" name="token_valit" value="{{ $token }}">
                                <label for="email_address">Registered Email ID (पंजीकृत ईमेल आईडी) <span class="text-danger">*</span></label>
                                <input type="text" id="email_address" class="form-control" name="email" placeholder="Enter registered email">
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="password">Password(पासवर्ड) <span class="text-danger">*</span></label>
                                <input type="password" id="password" class="form-control" name="password" placeholder="Enter new password">
                                @if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="password-confirm">Confirm Password(पासवर्ड की पुष्टि कीजिये) <span class="text-danger">*</span></label>
                                <input type="password" id="password-confirm" class="form-control" name="password_confirmation" placeholder="Confirm new password">
                                <div class="mt-2">
                                    <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
                                </div>
                                @if ($errors->has('password_confirmation'))
                                    <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                @endif
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="captcha">Captcha (કેપ્ચા) <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="text" class="form-control me-2 @error('captcha') is-invalid @enderror"
                                           id="captcha" name="captcha" placeholder="Enter Captcha" value="{{ old('captcha') }}">
                                    <div class="captcha-img me-2 captcha">
                                        <span>{!! captcha_img('default') !!}</span>
                                    </div>
                                    <button type="button" class="btn btn-success btn-refresh" title="Refresh Captcha">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                                @if ($errors->has('captcha'))
                                    <p class="text-danger mt-1">{{ $errors->first('captcha') }}</p>
                                @endif
                            </div>
                            <br>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Proceed</button>
                            </div>
                        </div> 
                    </form>                                       
                </div>
            </div>
        </div>  
    </div>
</div>

<!-- Add this script to toggle the password visibility -->


    <!-- Bootstrap core JavaScript-->
    <script src="{{url('')}}/vendor/jquery/jquery.min.js"></script>
    <script src="{{url('')}}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="{{url('')}}/vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="{{url('')}}/js/sb-admin-2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <script>
        @if(Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif
        @if(Session::has('error'))
            toastr.error("{{ Session::get('error') }}");
        @endif
    </script>
    <script>
    function togglePassword() {
        var password = document.getElementById("password");
        var confirmPassword = document.getElementById("password-confirm");
        var showPassword = document.getElementById("showPassword");
        
        if (showPassword.checked) {
            password.type = "text";
            confirmPassword.type = "text";
        } else {
            password.type = "password";
            confirmPassword.type = "password";
        }
    }
</script>
    <script>
        
        // custom js
        // Input Digit Only
        function validateInput(input) {
            input.value = input.value.replace(/\D/g, '');
        }
        // Input Char Only
        function validateInputChar(input) {
            input.value = input.value.replace(/[^a-zA-Z\s,.]/g, '');
        }

        function encryptEmail(email)
         {
        var key = CryptoJS.enc.Utf8.parse("mySecretKey@1234"); // exactly 16 characters for AES-128
        var encrypted = CryptoJS.AES.encrypt(email, key, {
            mode: CryptoJS.mode.ECB,
            padding: CryptoJS.pad.Pkcs7
        });
        return encrypted.toString(); // base64 output
         }

        function encryptPassword(password) 
        {
                var key = CryptoJS.enc.Utf8.parse("mySecretKey@1234"); // 16-character key
                var encrypted = CryptoJS.AES.encrypt(password, key, {
                    mode: CryptoJS.mode.ECB,
                    padding: CryptoJS.pad.Pkcs7
                });
                return CryptoJS.enc.Base64.stringify(encrypted.ciphertext); // clean base64
        }
        // refresh captcha
        $(".btn-refresh").click(function(){
            $.ajax({  
            type:'GET',  
            url:'/refresh_captcha',  
            success:function(data){  
                $(".captcha span").html(data.captcha);  
            }  
            });  
        });
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
    $(document).ready(function() {
        // Handle form submit via AJAX
        $('#forgotPasswordForm').on('submit', function(event) {
            event.preventDefault();  // Prevent default form submission

            var emailPlain = $('#email_address').val();
            var passwordPlain = $('#password').val();
            var passwordConfirm = $('#password-confirm').val();

            var emailEncrypted = encryptEmail(emailPlain);
            var passwordEncrypted = encryptPassword(passwordPlain);
            var passwordConfirmEncrypted = encryptPassword(passwordConfirm);

            var formData = $(this).serializeArray();

            formData = formData.map(field => {
                if (field.name === 'email') {
                    return { name: field.name, value: emailEncrypted };
                } else if (field.name === 'password') {
                    return { name: field.name, value: passwordEncrypted };
                }
                else if(field.name === 'password_confirmation')
                {
                    return {name:field.name, value: passwordConfirmEncrypted };
                }
                return field;
            });

            var finalData = $.param(formData);

            
            $.ajax({
                url: "{{ route('reset-password') }}",  // Laravel route to handle form submission
                type: "POST",
                data: finalData,
                success: function(data) {
                    if(data.status === 'success') {
                        toastr.success(data.message);
                        window.location.href = "{{ route('login') }}";
                    } else {
                        toastr.error(data.message);
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422 && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('An error occurred while processing your request.');
                    }
                }
            });
        });
    });
    </script>
</body>
</html>
