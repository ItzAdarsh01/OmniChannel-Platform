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
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
     <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/style.css">
    
    <script href="{{asset('js/cobrow.js')}}"></script>
    <style>
        #forgotTab {
            display: none; /* Hide div on page load */
        }
    </style>

</head>
@push('script-push')
<script>
    (function(w,t,c,p,s,e){p=new Promise(function(r){w[c]={client:function(){if(!s){
    s=document.createElement(t);s.src='https://js.cobrowse.io/CobrowseIO.js';s.async=1;s.crossOrigin='anonymous';
    e=document.getElementsByTagName(t)[0];e.parentNode.insertBefore(s,e);s.onload=function()
    {r(w[c]);};}return p;}};});})(window,'script','CobrowseIO');

    CobrowseIO.license = "f5yRJqeLubeqRg";    
    CobrowseIO.client().then(function(){
        CobrowseIO.start();
    });
  </script>
<script>
    //window.open("https://dgvclcrm.cyfuture.cloud/dashboard/complaintregister/9687851034");
</script>
@endpush
<body class="bg-gradient-primary">
    
<div class="login">
                        <div class="loginLeft-sec">
                            <img src="images/login.jpg">
                            <div class="login-banneroverlay">
                                {{-- <h1>Contrary to popular belief</h1>
                                <p>Lorem Ipsum is not simply random text</p> --}}
                                
                            </div>
                        </div>
                        <div class="loginRight-sec text-center">
                            <div class="login-content">
                                <div class="login-logo custom-margin-left">
                                    <img src="images/login-logo.jpg">
                                </div>
                                <div class="LoginTab" id="loginTab">
                                    <div class="login-heading">
                                        <p>Sign into your</p>
                                        <h2 class="heading2">DGVCL Dashboard</h2>   
                                    </div>                                 
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                            <form id="loginForm" name="loginForm">
                                                <ul>
                                                    <!-- Hidden Field for complaint_source -->
                                                    <input type="hidden" id="complaint_source" name="complaint_source" value="1" />
                                                    <!-- <input type="text" name="prevent_autofill" style="display:none;"> -->
                                                    <li>
                                                        <input type="text" id="email_or_username" name="email_or_username" placeholder="Enter Email or Username" autocomplete="off"/>
                                                        <i class="fa-solid fa-circle-user"></i>
                                                    </li>
                                                    <li>
                                                        {{-- <input type="Password" id="password" placeholder="Password" autocomplete="new-password"/> --}}
                                                        <input type="Password" id="password" placeholder="Password" autocomplete="off"/>
                                                        <i class="fa-solid fa-key" id="togglePassword" style="cursor: pointer;"></i>
                                                    </li>
                                                    <li class="captchaList">
                                                        <label class="">Enter Captcha</label>
                                                        <span>{{$question1}} + {{$question2}} = </span>
                                                        <input type="number" id="captcha" name="captcha" placeholder="Enter the answer" />
                                                    </li>
                                                    <li class="submitbtnList"><button type="submit">Login</button><button>Reset</button></li>
                                                    <li class="clickbtnList"><p>Forgot password (પાસવર્ડ ભૂલી ગયા છો) <a href="{{ route('forgetPassword') }}" onclick="showforgotDiv()">Click Here</a></p></li>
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
    <!-- <script src="{{ asset('js/custom_login.js') }}"></script> -->
    <script src="{{asset('js/crypto-js.min.js')}}"></script>
    <script>
        function showforgotDiv() 
{
    document.getElementById("forgotTab").style.display = "block";
    document.getElementById("loginTab").style.display = "none";
}
function showLoginDiv()
{
    document.getElementById("forgotTab").style.display = "none";
    document.getElementById("loginTab").style.display = "block";
}
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();

        //localStorage.removeItem('auth_token');

        const email_or_username = document.getElementById('email_or_username').value;
        const password = document.getElementById('password').value;
        const captcha = document.getElementById('captcha').value;
        const complaint_source = document.getElementById('complaint_source').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const secretKey ="dgvcl@2025#Key!!";
        const finalPassword = CryptoJS.AES.encrypt(
                CryptoJS.enc.Utf8.parse(password),
                CryptoJS.enc.Utf8.parse(secretKey),
                {
                    mode: CryptoJS.mode.ECB,
                    padding: CryptoJS.pad.Pkcs7
                }
            ).toString();

    fetch('api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken, 
    },
    credentials: 'include',
    body: JSON.stringify({
        email_or_username: email_or_username,
        password: finalPassword,
        captcha: captcha,
        complaint_source:complaint_source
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
    // console.log(data); // Log the API response

    if (data.token) {
        // Store the token in localStorage or a cookie
        localStorage.setItem('auth_token', data.token);
        // Redirect to the profile/dashboard after successful login
        if(data.user.role_id!=2 && data.user.role_id!=4)
        {
            if(!data.email_mobile_updated)
            {
            window.location.href = '/profile';  // Redirect to the profile route
            }
            else{
                window.location.href = '/dashboard';  // Redirect to the dashboard route
            } 
        }
        else
        {
              window.location.href = '/dashboard';  // Redirect to the dashboard route
        }
    } else {
        alert('Login failed');
    }
})
.catch(error => {
   // console.error('Error:', error);
    //alert(error.message); 
    let errorMessage = 'Something went wrong!';

    try {
        const parsedError = JSON.parse(error.message); // Try parsing JSON
        if (parsedError.message) {
            errorMessage = `Message - ${parsedError.message}`;
        }
    } catch (e) {
        errorMessage = `Message - ${error.message}`; // Fallback for non-JSON errors
    }

    alert(errorMessage); // Display the formatted message
});

    });

const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');

  togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
  });
  </script>


</body>

</html>
