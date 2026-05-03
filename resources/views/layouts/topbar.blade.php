@php
        $user=Auth::user();
@endphp
<nav class="navbar navbar-expand navbar-light topbar mb-4 static-top">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Search -->
    <!-- <h1 class="heading1">{{ __('messages.DGVCL') }}</h1> -->
     <h1 class="heading1">Cyserve CRM</h1>
    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto align-items-center">

        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>
            <!-- Dropdown - Messages -->
            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small"
                            placeholder="Search for..." aria-label="Search"
                            aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- Nav Item - Alerts -->
       

        <!-- Localization -->
        <!-- <div class="nav-link mt-2">
        <a href="{{ url('dashboard/lang/en') }}">English</a> | 
            <a href="{{ url('dashboard/lang/gu') }}">ગુજરાતી</a>
        </div> -->
        {{-- <a href="{{ route('softphone') }}" target="_blank">
            <img src="{{asset('images/telephone-call.png')}}" style="width: 30px; height: 30px; margin-right: 10px;margin-top: 10px;" alt="Cyfuture Dialer">
        </a> --}}
        <a href="javascript:void(0)" onclick="openSoftphone()">
    <img src="{{asset('imagess/telephone-call.png')}}" 
         style="width: 25px; height: 25px; margin-right: 10px;margin-top: 10px;" 
         alt="Cyfuture Dialer">
</a>

<!--  FACEBOOK + WHATSAPP Cards -->
<div class="d-flex align-items-center" style="gap:12px; margin-right:10px; margin-top:30px; margin-left: 30px;">

    <!-- Facebook -->
    <div class="square-card flip-card-small">
        <div class="flip-inner">

            <div class="front bg-primary">
                <i class="fab fa-facebook"></i>
                <a href="{{ route('facebookcomplaints') }}" style="color: white; text-decoration: none;">
                    <div class="count text-center">{{ $facebookCount ?? 0 }}</div>
                    <small>FACEBOOK</small>
                </a>
            </div>

            <div class="back bg-dark ">
                <small>Unattended</small>
                <div class="count text-center">{{ $facebookCount ?? 0 }}</div>
            </div>

        </div>
    </div>

    <!-- WhatsApp -->
    <div class="square-card flip-card-small">
        <div class="flip-inner">

            <div class="front bg-success">
                <i class="fab fa-whatsapp"></i>
                <a href="{{ route('whatsappcomplaintlist') }}" style="color: white; text-decoration: none;">
                    <div class="count text-center">{{ $whatsappCount ?? 0 }}</div>
                    <small>WHATSAPP</small>
                </a>
            </div>

            <div class="back bg-dark">
                <small>Unattended</small>
                <div class="count text-center">{{ $whatsappCount ?? 0 }}</div>
            </div>

        </div>
    </div>

    <!-- Email -->
    <div class="square-card flip-card-small">
        <div class="flip-inner">

            <div class="front bg-danger">
                <i class="fas fa-envelope"></i>
                <a href="{{ route('emailmessage') }}" style="color: white; text-decoration: none;">
                    <div class="count text-center">{{ $emailCount ?? 0 }}</div>
                    <small>EMAIL</small>
                </a>    
            </div>

            <div class="back bg-dark">
                <small>Unattended</small>
                <div class="count text-center">{{ $emailCount ?? 0 }}</div>
            </div>
        </div>
    </div>

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">                
                <img class="img-profile rounded-circle"
                    src="{{url('')}}/img/undraw_profile.svg">
                <span class="ml-2 mr-2 d-none d-lg-inline text-gray-600 small">{{$user->name}}</span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ url('profile') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                <a class="dropdown-item" href="{{ url('change_password') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Change Password
                </a>
                
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" onclick="logout()" href="#">Logout </a>
            </div>
        </li>

    </ul>

</nav>
@if (env('APP_MAINTENANCE') === true)
    <marquee behavior="scroll" direction="left" scrollamount="5" style="font-size: 20px; color: #ff0000; margin-top: -10px;">
        ⚠️ {{env('APP_MAINTENANCE_MESSAGE')}}
    </marquee>
@endif
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    function logout() {
        // Prevent the default action of the link (navigating to the logout route)
        event.preventDefault();

        // Get the token from localStorage or where it is stored
        var token = localStorage.getItem('auth_token'); // or sessionStorage, cookies, etc.

        // Check if token exists
        if (!token) {
            alert('No token found. User might already be logged out.');
            return;
        }
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        console.log(token);
        // Perform the logout request using AJAX
        $.ajax({
            url: '/api/logout', // The logout API endpoint
            type: 'POST', // POST request
            headers: {
                'Authorization': 'Bearer ' + token, // Send the token in the header
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"), 
            },
            success: function(response) {
                // If logout is successful, clear the token from storage
                
                localStorage.removeItem('auth_token'); // Remove token from storage (or use cookies/sessionStorage)
                if(localStorage.getItem('user')) {
                    localStorage.removeItem('user');
                }
                // Optionally, log the response or handle it
                console.log(response.message); // Optional: log the message from response

                // Redirect to the login page
                window.location.href = "{{route('login')}}"; // Redirect to the login page (modify if needed)
            },
            error: function(xhr, status, error) {
                // Handle error if logout fails
                console.error('Logout failed:', error);
                alert('Logout failed. Please try again.');
            }
        });
    }
    </script>

    <script>
let softphoneWindow = null;

function openSoftphone() {
    // If already open, focus it
    if (softphoneWindow && !softphoneWindow.closed) {
        softphoneWindow.focus();
        return;
    }

    softphoneWindow = window.open(
        "{{ route('softphone') }}",
        "SoftphoneWindow",
        "width=300,height=500,top=100,left=200,resizable=yes,scrollbars=yes"
    );

    if (!softphoneWindow) {
        alert("Popup blocked! Please allow popups for this site.");
    }
}
</script>
<script>
setInterval(() => {
    document.querySelectorAll('.flip-card-small').forEach(card => {
        card.classList.toggle('flip');
    });
}, 2000);
</script>