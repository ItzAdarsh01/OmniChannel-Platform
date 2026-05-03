<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Cyserve</title>

    <!-- Custom fonts for this template-->
    <link href="{{asset('vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="{{asset('csss/sb-admin-2.min.css')}}" rel="stylesheet">
    <link href="{{asset('csss/style.css')}}" rel="stylesheet">
    <link href="{{asset('csss/toastr.min.css')}}" rel="stylesheet">
    {{-- <link href="{{asset('csss/roster.css')}}" rel="stylesheet"> --}}
    {{-- @if(request()->routeIs('roster.upload'))
    <link href="{{ asset('csss/roster.css') }}" rel="stylesheet">
    @endif --}}
    {{-- <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}"> --}}
    <link rel="icon" type="image/x-icon" href="">
    <style>
        /* Active submenu (persistent highlight) */
        .active-submenu {
            background-color: rgb(208, 20, 105) !important;
            color: #fff !important;
            font-weight: 600;
            border-radius: 4px;
        }

        /* Optional: hover polish */
        .collapse-item:hover {
            background-color: rgb(208, 20, 105);
            color: #fff;
        }
    </style>
</head>

<body id="page-top">

    @php
    //dd(Auth::user());
        $userId = Auth::user()->id;
    @endphp

    <!-- Page Wrapper -->
    <div id="wrapper" class="main-wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion left-panel" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <li>
                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('dashboard')}}">
                    <!-- <div class="sidebar-brand-text mx-3"><img src="{{asset('imagess/web-logo.png')}}"></div> -->
                     <div class="sidebar-brand-text mx-3"><img src="{{asset('imagess/cyfuture_logo.jpg')}}"></div>
                </a>
            </li>

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{route('dashboard')}}">
                    <span>{{__('messages.dashboard')}}</span>
                </a>
            </li>

            @php
                // Get the list of module IDs that the user has permission to view
                $modulesWithPermission = App\Models\Userpermission::where('user_id', $userId)
                    ->where('view', 1) // Only the modules the user can view
                    ->pluck('module_id')
                    ->toArray(); // Convert to array
            @endphp

            <!-- Nav Item - Pages Collapse Menu -->
            @foreach($menus as $menu)
                @if(in_array($menu->id, $modulesWithPermission))
                
                @php
                    $submodules = App\Models\Module::where('module_id', $menu->id)->get();
                @endphp

                    <li class="nav-item">

                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ $menu->id }}"
                            aria-expanded="true" aria-controls="collapse{{ $menu->id }}" onclick="toggleCollapseState({{ $menu->id }})">
                            <span>{{ Session::get('locale') == 'gu' && !empty($menu->module_name_gujarati) ? $menu->module_name_gujarati : $menu->module_name }}
                            </span>
                        </a>
                        <!-- <div id="collapse{{ $menu->id }}" class="collapse" aria-labelledby="heading{{ $menu->id }}" data-parent="#accordionSidebar"> -->
                        <div id="collapse{{ $menu->id }}" 
                            class="collapse {{ collect($submodules)->contains(function($sub) {
                                return request()->is('dashboard/' . strtolower(str_replace(' ', '', $sub->module_url ?? $sub->module_name)));
                            }) ? 'show' : '' }}"
                            aria-labelledby="heading{{ $menu->id }}" 
                            data-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">
                                @php
                                    $submodules = App\Models\Module::where('module_id', $menu->id)->get();
                                @endphp

                                @foreach($submodules as $submodule)
                                    @if(in_array($submodule->id, $modulesWithPermission))
                                        @if($submodule->module_url !=NULL || $submodule->module_url !='')
                                              @php  $url= $submodule->module_url; @endphp
                                        @else
                                              @php  $url=$submodule->module_name; @endphp
                                        @endif
                                        <!-- <a class="collapse-item" href="{{ url('/dashboard/' . strtolower(str_replace(' ', '', $url))) }}"> -->
                                            @php
                                                $routeUrl = '/dashboard/' . strtolower(str_replace(' ', '', $url));
                                                $isActive = request()->is(ltrim($routeUrl, '/'));
                                            @endphp

                                            <a class="collapse-item {{ $isActive ? 'active-submenu' : '' }}" 
                                            href="{{ url($routeUrl) }}" target="{{ $submodule->id == 126 ? '_blank' : '_self' }}">
                                        {{ Session::get('locale') == 'gu' && !empty($menu->module_name_gujarati) ? $submodule->module_name_gujarati : $submodule->module_name }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
        <!-- End of Sidebar -->

        @yield('dynamic_page')

    </div>
    <!-- End of Page Wrapper -->



    <!-- inbound call pop-up -->
    <!-- <div id="incomingCallPopup" style="
        display:none;
        position:fixed;
        top:30px;
        right:30px;
        z-index:999999;
        background:#28a745;
        color:#fff;
        padding:20px 25px;
        border-radius:12px;
        box-shadow:0 10px 25px rgba(0,0,0,0.4);
        min-width:320px;
        font-size:16px;
    ">
        <div><strong>📞 Incoming Call</strong></div>
        <div id="callNumber" style="font-size:20px; font-weight:bold; margin-top:5px;"></div>
        <div id="callAgent" style="margin-top:5px;"></div>

        <button onclick="$('#incomingCallPopup').hide()" style="
            margin-top:10px;
            background:red;
            color:#fff;
            border:none;
            padding:6px 12px;
            border-radius:5px;
            cursor:pointer;
        ">
            Close
        </button>
    </div> -->




    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('jss/jquery-ui.min.js')}}"></script>
    <script src="{{ asset('jss/form-builder.min.js') }}"></script>
    <script src="{{ asset('jss/form-render.min.js') }}"></script>
    <script src="{{ asset('jss/form-builder-js.js') }}"></script>
    <script src="{{ asset('jss/form-builder-edit.js') }}"></script>
    <script src="{{ asset('jss/form-render-js.js') }}"></script>
    <script src="{{asset('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    

    <!-- Core plugin JavaScript-->
    <script src="{{asset('vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('jss/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Page level custom scripts -->
    <script src="{{asset('jss/demo/datatables-demo.js')}}"></script>
    <script src="{{asset('jss/custom.js')}}"></script>
    <!-- <script src="{{ asset('complaintjss/complaint-view.js') }}"></script> -->
    <script src="{{ asset('jss/toastr.min.js') }}"></script>

    <!-- This will load the JavaScript from the dynamic page -->
    @yield('scripts')

    <script>
        // Function to handle the state of the collapse menu
        function toggleMenuState(menuId) {
            var collapseElement = $('#collapse' + menuId);
            
            // Check if the collapse is open or closed
            if (collapseElement.hasClass('show')) {
                // If it's open, we collapse it
                collapseElement.removeClass('show');
            } else {
                // If it's closed, we expand it
                collapseElement.addClass('show');
            }
        }
        // On page load, ensure the correct collapse state
        $(document).ready(function() {
            // Add a listener for the collapse toggle to store the state
            $('#accordionSidebar .collapse').on('show.bs.collapse', function() {
                $(this).siblings('.nav-link').attr('aria-expanded', 'true');
            });

            $('#accordionSidebar .collapse').on('hide.bs.collapse', function() {
                $(this).siblings('.nav-link').attr('aria-expanded', 'false');
            });
        });
        flatpickr("#from_date, #to_date", {
            dateFormat: "d/m/Y",
            allowInput: true
        });
    </script>



    
</body>
</html>
