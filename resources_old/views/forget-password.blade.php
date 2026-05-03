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
    <link href="{{url('')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"> --}}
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
        </div>
        <div class="loginRight-sec text-center">
            <div class="login-content">
                <div class="login-logo custom-margin-left">
                    <img src="images/login-logo.jpg">
                </div>
                <div class="LoginTab" id="forgotTab">
                    <div class="login-heading">
                        <p>Forgot Password?</p>
                        <h2 class="heading2">Enter below details</h2>   
                    </div>                                 
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form id="forgotForm" name="forgotForm">
                                <ul>
                                        
                                    <li>
                                        <input type="text" id="forgotemailorusename" placeholder="Enter Email or Username" />
                                        <i class="fa-solid fa-circle-user"></i>
                                    </li>
                                    <li>
                                        <input type="number" id="forgotmobile_no" placeholder="Please Enter Your Registered Mobile No." />
                                        <i class="fa-solid fa-mobile"></i>
                                    </li>
                                    <li class="captchaList">
                                        <label class="">Enter Captcha</label>
                                        <span>{{$question1}} + {{$question2}} = </span>
                                        <input type="number" id="captchaforgot" name="captchaforgot" placeholder="Enter the answer" />
                                    </li>
                                    <li class="submitbtnList"><button type="submit">Proceed</button><button>Reset</button></li>
                                    <li class="clickbtnList"><p>Back to login  <a href="javascript:void(0);" onclick="showLoginDiv()">Click Here</a></p></li>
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
</body>
</html>
