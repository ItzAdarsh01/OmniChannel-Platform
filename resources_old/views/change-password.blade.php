
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DGVCL-Change Password</title>

    <!-- Custom fonts for this template-->
    <link href="{{url('')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"> --}}

    <!-- Custom styles for this template-->
    <!-- <link href="{{url('')}}/css/sb-admin-2.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        #forgotTab {
            display: none; /* Hide div on page load */
        }
    </style>

</head>

<body class="bg-gradient-primary">
    
<div class="login">
                        <div class="loginLeft-sec">
                            <img src="images/login.jpg">
                            <div class="login-banneroverlay">
                                
                            </div>
                        </div>
                        <div class="loginRight-sec text-center">
                            <div class="login-content">
                                <div class="login-logo custom-margin-left">
                                    <img src="images/login-logo.jpg">
                                </div>
                                <div class="LoginTab" id="loginTab">
                                    <div class="login-heading">
                                        <p>Change Password</p>
                                        <h2 class="heading2">DGVCL Dashboard</h2>   
                                    </div>                                 
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                            <form id="changePasswordForm" name="changePasswordForm">
                                                <input type="hidden" name="usermobile" id="usermobile" value="{{$mobile_number}}">
                                                <ul>
                                                    <li>
                                                        <input type="password" autocomplete="off" id="password" placeholder="Please Enter New Password" />
                                                        <i class="fa-solid fa-circle-user"></i>
                                                    </li>
                                                    <li>
                                                        <input type="password" autocomplete="off" id="cpassword" placeholder="Confirm Password"/>
                                                        <i class="fa-solid fa-key"></i>
                                                    </li>

                                                    <li>
                                                        <input type="number" id="otp" placeholder="Please Enter OTP" />
                                                        <i class="fa-solid fa-mobile"></i>
                                                    </li>
                                                    
                                                    <li class="submitbtnList"><button type="submit">Submit</button></li>
                                                    <li class="clickbtnList"><p>Login Form  <a href="{{url('')}}">Click Here</a></p></li>
                                                    <!-- <li class="clickbtnList border-top"><p>Don’t have account?  <a href="#">Signup</a></p></li> -->
                                                </ul>
                                            </form>
                                        </div>                                        
                                    </div>
                                </div>
                            </div>  
                        </div>
                    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{url('')}}/vendor/jquery/jquery.min.js"></script>
    <script src="{{url('')}}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{url('')}}/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{url('')}}/js/sb-admin-2.min.js"></script>

<script>
document.getElementById('changePasswordForm').addEventListener('submit', function (e) {
        e.preventDefault();

        //localStorage.removeItem('auth_token');

        const password = document.getElementById('password').value;
        const cpassword= document.getElementById('cpassword').value;
        const mobileno= document.getElementById('usermobile').value;
        const otp= document.getElementById('otp').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('api/changepassword', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken, 
    },
    body: JSON.stringify({
        password: password,
        cpassword: cpassword,
        mobile_no: mobileno,
        otp:otp
    }),
})
.then(response => {
   // console.log('Response:', response);  // Log the response object
    if (!response.ok) {
        return response.text().then(text => { // Get error response body if not OK
            throw new Error(text);  // Throw the error to be caught in the catch block
        });
    }
    return response.json();  // Proceed if the response is OK
})
.then(data => {
    //console.log('API Response:', data);  // Log the API response

    if (data.status_code == '200') {
        alert("Your password updated successfully.");
        // Redirect to the dashboard after successful login
        window.location.href = '/';  // Redirect to the dashboard route
        
    } else {
        alert('Login failed');
    }
})
.catch(error => {
   // console.error('Error:', error);
    alert('Something went wrong! ' + error.message);  // Show the detailed error message
});
});

</script>
</body>

</html>
