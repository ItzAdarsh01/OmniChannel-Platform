

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}"> -->
     <!-- <link rel="icon" type="image/x-icon" href=""> -->

    <title>Cyfuture CRM</title>

    <!-- Custom fonts for this template-->
    <link href="{{url('')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"> --}}

    <!-- Custom styles for this template-->
    <!-- <link href="{{url('')}}/css/sb-admin-2.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="csss/all.css">
    <link rel="stylesheet" href="csss/style.css">
    <style>
       
    /* Make the image cover the entire left area */
    .loginLeft-sec img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* This prevents stretching while filling the area */
        display: block;
    }

    
        #forgotTab {
            display: none; /* Hide div on page load */
        }
    </style>

</head>

<body class="bg-gradient-primary">
    
<div class="login">
                        <div class="loginLeft-sec">
                            <img src="imagess/login-new.jpg">
                            <div class="login-banneroverlay">
                                {{-- <h1>Contrary to popular belief</h1>
                                <p>Lorem Ipsum is not simply random text</p> --}}
                                
                            </div>
                        </div>
                        <div class="loginRight-sec text-center">
                            <div class="login-content">
                                <div class="login-logo text-center">
                                    <!-- <img src="images/login-logo.jpg"> -->
                                     <img src="imagess/cyfuture_logo.jpg">
                                </div>
                                <div class="LoginTab" id="loginTab">
                                    <div class="login-heading">
                                        <!-- <p>Sign into your</p>
                                        <h2 class="heading2">DGVCL Dashboard</h2>    -->
                                        <p>Sign in into</p>
                                        <h2 class="heading2">Cyserve CRM</h2> 
                                    </div>                                 
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                            <form id="loginForm" name="loginForm">
                                                <ul>
                                                    <!-- Hidden Field for complaint_source -->
                                                    <input type="hidden" id="complaint_source" name="complaint_source" value="" />
                                                    <li>
                                                        <input type="text" id="email_or_username" name="email_or_username" placeholder="Enter Email or Username" autocomplete="off"/>
                                                        <i class="fa-solid fa-circle-user"></i>
                                                    </li>
                                                    <li>
                                                        <input type="Password" id="password" placeholder="Password" autocomplete="new-password"/>
                                                        <i class="fa-solid fa-key" id="togglePassword" style="cursor: pointer;"></i>
                                                    </li>
                                                    <li class="captchaList">
                                                        <label class="">Enter Captcha</label>
                                                        <span>{{$question1}} + {{$question2}} = </span>
                                                        <input type="number" id="captcha" name="captcha" placeholder="Enter the answer" />
                                                    </li>
                                                    <li class="submitbtnList"><button type="submit">Login</button><button>Reset</button></li>
                                                    <li class="clickbtnList"><p>Forgot password <a href="{{ route('forgetPassword') }}" onclick="showforgotDiv()">Click Here</a></p></li>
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
    <script src="{{url('')}}/jss/sb-admin-2.min.js"></script>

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
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken, 
    },
    body: JSON.stringify({
        email_or_username: email_or_username,
        password: password,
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
    //console.log('API Response:', data);  // Log the API response

    if (data.token) {
         //alert('Login successful!');
        // Store the token in localStorage or a cookie
        localStorage.setItem('auth_token', data.token);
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


//     //Forgot form submission code
//     document.getElementById('forgotForm').addEventListener('submit', function (e) {
//         e.preventDefault();

        
//         const forgotemailorusename = document.getElementById('forgotemailorusename').value;
//         const forgotmobile_no = document.getElementById('forgotmobile_no').value;
//         const captchaforgot = document.getElementById('captchaforgot').value;
//         const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

//     fetch('api/forgotpassword', {
//     method: 'POST',
//     headers: {
//         'Content-Type': 'application/json',
//         'Accept': 'application/json',
//         'X-CSRF-TOKEN': csrfToken, 
//     },
//     body: JSON.stringify({
//         forgotemailorusename: forgotemailorusename,
//         forgotmobile_no: forgotmobile_no,
//         captchaforgot: captchaforgot
//     }),
// })
// .then(response => {
//     if (!response.ok) {
//         return response.text().then(text => { // Get error response body if not OK
//             throw new Error(text);  // Throw the error to be caught in the catch block
//         });
//     }
//     return response.json();  // Proceed if the response is OK
// })
// .then(data => {
//     if (data.status_code == '200') {
//         // Redirect to the dashboard after successful login
//         document.cookie = "mobile_number=" + forgotmobile_no + "; path=/; max-age=300";
//         window.location.href = '/change-password';  // Redirect to the dashboard route
//     } else {
//         alert('Email/Username and Password does not matched with our records');
//     }
// })
// .catch(error => {
//    // console.error('Error:', error);
//     alert('Something went wrong! ' + error.message);  // Show the detailed error message
// });

//     });
const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');

  togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
  });
</script>
<!-- <script>
fetch("https://api.ipify.org?format=json")
  .then(response => response.json())
  .then(data => {
    const clientIp = data.ip;
    // Send IP to Laravel to store in session
    fetch('/api/store-ip', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ ip: clientIp })
    })
    .then(res => res.json())
    .then(resData => console.log(resData));
  });
</script> -->
</body>

</html>
