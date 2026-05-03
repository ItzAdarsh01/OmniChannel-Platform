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
    <link href="{{asset('vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template-->
    <link href="{{asset('css/sb-admin-2.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/style.css')}}" rel="stylesheet">
    <script href="{{asset('js/cobrow.js')}}"></script>
    <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.ico')}}">
</head>

@stack('script-push')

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
                    <div class="sidebar-brand-text mx-3"><img src="{{asset('images/web-logo.png')}}"></div>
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
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ $menu->id }}"
                            aria-expanded="true" aria-controls="collapse{{ $menu->id }}" onclick="toggleCollapseState({{ $menu->id }})">
                            <span>{{ Session::get('locale') == 'gu' && !empty($menu->module_name_gujarati) ? $menu->module_name_gujarati : $menu->module_name }}
                            </span>
                        </a>
                        <div id="collapse{{ $menu->id }}" class="collapse" aria-labelledby="heading{{ $menu->id }}" data-parent="#accordionSidebar">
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
                                        <a class="collapse-item" href="{{ url('/dashboard/' . strtolower(str_replace(' ', '', $url))) }}">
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

    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> -->
    <link rel="stylesheet" href="{{asset('css/flatpickr.min.css')}}">
    <script src="{{asset('js/flatpickr.js')}}"></script>
    <!-- Page level custom scripts -->
    <script src="{{asset('js/demo/datatables-demo.js')}}"></script>
    <script src="{{asset('js/custom.js')}}"></script>
    <script src="{{asset('js/chart.js')}}"></script>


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
