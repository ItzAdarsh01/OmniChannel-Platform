<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>Dgvcl-crm</title>

    <!-- Custom fonts for this template-->
    <link href="{{url('')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    {{-- <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet"> --}}

    <!-- Custom styles for this template-->
    <link href="{{url('')}}/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="{{url('')}}/css/style.css" rel="stylesheet">

</head>

<body id="page-top">

    @php
        $userId=Auth::user()->id;
    @endphp

    {{-- {{dd(Auth::user()->id);}} --}}
    {{-- @foreach($menus as $menu)
    <h7>{{$menu->module_name}}</h7>
        @endforeach    --}}
    <!-- Page Wrapper -->
    <div id="wrapper" class="main-wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion left-panel" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <li>
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('dashboard')}}">
               
                <div class="sidebar-brand-text mx-3"><img src="{{url('')}}/images/web-logo.png"></div>
            </a>
        </li>
        
           
        
            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{route('dashboard')}}">
                    
                    <span>Dashboard</span></a>
            </li>
        
           
        
            <!-- Heading -->
            <!-- <div class="sidebar-heading">
                Interface
            </div> -->
            @php
            // Get the user ID of the logged-in user
           // $userId = Auth::user()->id;
        
            // Get the list of module IDs that the user has permission to view
            $modulesWithPermission = App\Models\Userpermission::where('user_id', $userId)
                ->where('view', 1) // Only the modules the user can view
                ->pluck('module_id')
                ->toArray(); // Convert to array
        @endphp
           
           {{-- {{dd($modulesWithPermission);}} --}}
            <!-- Nav Item - Pages Collapse Menu -->
            @foreach($menus as $menu)
    <!-- Check if the user has permission to view the module -->
    @if(in_array($menu->id, $modulesWithPermission))
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ $menu->id }}"
                aria-expanded="true" aria-controls="collapse{{ $menu->id }}">
                <span>{{ $menu->module_name }}</span>
            </a>
            <div id="collapse{{ $menu->id }}" class="collapse" aria-labelledby="heading{{ $menu->id }}" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <!-- Fetch Submodules where module_id = this module's id -->
                    @php
                        $submodules = App\Models\Module::where('module_id', $menu->id)->get();
                    @endphp

                    @foreach($submodules as $submodule)
                        <!-- Check if the user has permission to view the submodule -->
                        @if(in_array($submodule->id, $modulesWithPermission))
                            <a class="collapse-item" href="{{ url('/dashboard/' . strtolower(str_replace(' ', '', $submodule->module_name))) }}">
                                {{ $submodule->module_name }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </li>
    @endif
@endforeach


            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Modules</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Components:</h6>
                        <a class="collapse-item" href="{{url('/dashboard/modules')}}">Add Modules</a>
                        <a class="collapse-item" href="{{url('/dashboard/modulelist')}}">View Modules</a>
                    </div>
                </div>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaster"
                    aria-expanded="true" aria-controls="collapseMaster">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Master</span>
                </a>
                <div id="collapseMaster" class="collapse" aria-labelledby="headingMaster" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Components:</h6>
                        <a class="collapse-item" href="{{ url('faqs') }}">Area Update</a>
                        <a class="collapse-item" href="{{ url('announcements') }}">Add area</a>
                        <a class="collapse-item" href="{{ url('announcements') }}">FRT,JEE,AE Number Update</a>
                    </div>
                </div>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInbound"
                    aria-expanded="true" aria-controls="collapseInbound">
                    <i class="fas fa-fw fa-phone"></i>
                    <span>Inbound</span>
                </a>
                <div id="collapseInbound" class="collapse" aria-labelledby="headingInbound" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Inbound Options:</h6>
                        <a class="collapse-item" href="{{ url('/dashboard/complaint-register') }}">Complaint Register</a>
                        <a class="collapse-item" href="{{ url('/dashboard/complaint-details') }}">Complaint Details</a>
                        <a class="collapse-item" href="{{ url('/dashboard/non-registered-mobile') }}">Non-Registered Mobile</a>
                    </div>
                </div>
            </li> --}}
            


            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFollowUpCalls"
                    aria-expanded="true" aria-controls="collapseFollowUpCalls">
                    <i class="fas fa-fw fa-phone-alt"></i>
                    <span>Follow Up Call</span>
                </a>
                <div id="collapseFollowUpCalls" class="collapse" aria-labelledby="headingFollowUpCalls" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Follow Up Call Options:</h6>
                        <a class="collapse-item" href="{{ url('/dashboard/frt-feedback') }}">FRT Feedback</a>
                        <a class="collapse-item" href="{{ url('/dashboard/jee-feedback') }}">JEE Feedback</a>
                        <a class="collapse-item" href="{{ url('/dashboard/ae-feedback') }}">AE Feedback</a>
                        <a class="collapse-item" href="{{ url('/dashboard/pendancy-follow-up') }}">Pendancy Follow Up</a>
                        <a class="collapse-item" href="{{ url('/dashboard/enquiry') }}">Enquiry</a>
                        <a class="collapse-item" href="{{ url('/dashboard/closed-complaints') }}">Closed Complaints</a>
                    </div>
                </div>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCustomerFeedback"
                    aria-expanded="true" aria-controls="collapseCustomerFeedback">
                    <i class="fas fa-fw fa-comment-dots"></i>
                    <span>Customer Feedback</span>
                </a>
                <div id="collapseCustomerFeedback" class="collapse" aria-labelledby="headingCustomerFeedback" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Customer Feedback Options:</h6>
                        <a class="collapse-item" href="{{ url('/dashboard/customer-feedback-follow') }}">Follow</a>
                        <a class="collapse-item" href="{{ url('/dashboard/customer-feedback-mis') }}">MIS</a>
                    </div>
                </div>
            </li> --}}

            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAreaShutdown"
                    aria-expanded="true" aria-controls="collapseAreaShutdown">
                    <i class="fas fa-fw fa-power-off"></i>
                    <span>Area Shutdown</span>
                </a>
                <div id="collapseAreaShutdown" class="collapse" aria-labelledby="headingAreaShutdown" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Area Shutdown Options:</h6>
                        <a class="collapse-item" href="{{ url('/dashboard/area-shutdown') }}">Area Shutdown</a>
                    </div>
                </div>
            </li> --}}
            
            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReport"
                    aria-expanded="true" aria-controls="collapseReport">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Report</span>
                </a>
                <div id="collapseReport" class="collapse" aria-labelledby="headingReport" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Report Options:</h6>
                        <a class="collapse-item" href="{{ url('/dashboard/mis-report') }}">MIS Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/reopen-mis') }}">Re-open MIS</a>
                        <a class="collapse-item" href="{{ url('/dashboard/complaint-wise-report') }}">Complaint-wise Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/dashboard-report') }}">Dashboard Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/top-worst-report') }}">Top/Worst Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/graph-view') }}">Graph View</a>
                        <a class="collapse-item" href="{{ url('/dashboard/rts-form-a') }}">RTS Form A</a>
                        <a class="collapse-item" href="{{ url('/dashboard/enquiry-report') }}">Enquiry Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/circle-wise-report') }}">Circle Wise Report</a>
                        <a class="collapse-item" href="{{ url('/dashboard/area-shutdown-report') }}">Area Shutdown Report</a>
                    </div>
                </div>
            </li> --}}
            
        
            <!-- Nav Item - Utilities Collapse Menu -->
            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>UMS</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Utilities:</h6>
                        <a class="collapse-item" href="{{url('dashboard/users')}}">User</a>
                        <a class="collapse-item" href="{{url('dashboard/role')}}">Roles</a>
                        
                    </div>
                </div>
            </li> --}}
        
            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFaqsAnnouncements"
                    aria-expanded="true" aria-controls="collapseFaqsAnnouncements">
                    <i class="fas fa-fw fa-question-circle"></i>
                    <span>FAQs/Announcements</span>
                </a>
                <div id="collapseFaqsAnnouncements" class="collapse" aria-labelledby="headingFaqsAnnouncements" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Content:</h6>
                        <a class="collapse-item" href="{{ url('faqs') }}">FAQs</a>
                        <a class="collapse-item" href="{{ url('announcements') }}">Announcements</a>
                    </div>
                </div>
            </li> --}}
            <!-- Divider -->
            {{-- <hr class="sidebar-divider"> --}}
        
            <!-- Heading -->
            {{-- <div class="sidebar-heading">
                Addons
            </div> --}}
        
            <!-- Nav Item - Pages Collapse Menu -->
            {{-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Pages</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Login Screens:</h6>
                        <a class="collapse-item" href="login.html">Login</a>
                        <a class="collapse-item" href="register.html">Register</a>
                        <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                        <div class="collapse-divider"></div>
                        <h6 class="collapse-header">Other Pages:</h6>
                        <a class="collapse-item" href="404.html">404 Page</a>
                        <a class="collapse-item" href="blank.html">Blank Page</a>
                    </div>
                </div>
            </li> --}}
        
            <!-- Nav Item - Charts -->
            {{-- <li class="nav-item">
                <a class="nav-link" href="charts.html">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Charts</span></a>
            </li> --}}
        
            <!-- Nav Item - Tables -->
            {{-- <li class="nav-item">
                <a class="nav-link" href="tables.html">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tables</span></a>
            </li>
         --}}
            <!-- Divider -->
            <!-- <hr class="sidebar-divider d-none d-md-block"> -->
        
            <!-- Sidebar Toggler (Sidebar) -->
            <!-- <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div> -->
        
        
        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column w-100">

        <!--  TOP HEADER -->
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom bg-white">

            <h5 class="mb-0">Cyserve CRM</h5>

            <!--  GLOBAL CARDS -->
            <div class="d-flex align-items-center" style="gap:15px;">

                <!-- Facebook -->
                <div class="square-card flip-card-small">
                    <div class="flip-inner">

                        <div class="front bg-primary">
                            <i class="fab fa-facebook"></i>
                            <div class="count">{{ $facebookCount ?? 0 }}</div>
                            <small>FB</small>
                        </div>

                        <div class="back bg-dark">
                            <small>Unreplied</small>
                            <div class="count">{{ $facebookCount ?? 0 }}</div>
                        </div>

                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="square-card flip-card-small">
                    <div class="flip-inner">

                        <div class="front bg-success">
                            <i class="fab fa-whatsapp"></i>
                            <div class="count">{{ $whatsappCount ?? 0 }}</div>
                            <small>WA</small>
                        </div>

                        <div class="back bg-dark">
                            <small>Unreplied</small>
                            <div class="count">{{ $whatsappCount ?? 0 }}</div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    <!-- PAGE CONTENT -->
    <div class="p-3">
        @yield('dynamic_page')
    </div>

</div>

        @yield('dynamic_page')

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    {{-- <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a> --}}

    <!-- Logout Modal-->
    {{-- <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Bootstrap core JavaScript-->
    <script src="{{url('')}}/vendor/jquery/jquery.min.js"></script>
    <script src="{{url('')}}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{url('')}}/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{url('')}}/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    {{-- <script src="{{url('')}}/vendor/chart.js/Chart.min.js"></script> --}}
    <script src="{{url('')}}/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="{{url('')}}/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    {{-- <script src="{{url('')}}/js/demo/chart-area-demo.js"></script>
    <script src="{{url('')}}/js/demo/chart-pie-demo.js"></script> --}}
    <script src="{{url('')}}/js/demo/datatables-demo.js"></script>
    <script src="{{url('')}}/js/custom.js"></script>
    <script>
    setInterval(() => {
        document.querySelectorAll('.flip-card-small').forEach(card => {
            card.classList.toggle('flip');
        });
    }, 2000);
    </script>

    <!-- This will load the JavaScript from the dynamic page -->
        @yield('scripts')
</body>

</html>