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
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">SDO Code Wise Complaints:</h1>
                <button onclick="printdiv('printSection')" class="btn btn-primary"><i class="fa fa-print" aria-hidden="true"></i>  Print SDO Summary</button>
            </div>
            <!-- Content Row -->
            <div class="row">
            
            @foreach ($groupedBySDO as $sdoCode => $group)
                <div class="col-xl-2 col-md-6 mb-4 ">
                    <div class="card border-left-primary shadow h-100 py-2">
                    <a href="#" class="stretched-link"></a>
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold mb-1">
                                        SDO Name: {{ sdoDeatils($sdoCode) }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold" style="color:#d01469;"><span style="font-size:11px;">Total Complaints:</span> {{ $group->count() }}</div>
                                </div>
                                <div class="col-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </div>
        <!-- Hidden table for printing -->
        <div class="d-none d-print-block">
            <table border="1" width="100%" cellspacing="0" cellpadding="8" class="printSection">
                <thead style="background-color:#f1f1f1;">
                    <tr>
                        <th>SDO Code</th>
                        <th>SDO Name</th>
                        <th>Total Complaints</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groupedBySDO as $sdoCode => $group)
                        <tr>
                            <td>{{ $sdoCode }}</td>
                            <td>{{ sdoDeatils($sdoCode) }}</td>
                            <td>{{ $group->count() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @include('layouts.footer')
</div>
<script src="https://dgvclcrm.cyfuture.cloud/vendor/jquery/jquery.min.js"></script>
<script>
    function printdiv(className) {
        var header_str = '<html><head><title>' + document.title + '</title></head><body>';
        var footer_str = '</body></html>';
        var element = document.querySelector('.' + className); // Just one print table now
        var new_str = element.outerHTML;
        var old_str = document.body.innerHTML;
        document.body.innerHTML = header_str + new_str + footer_str;
        window.print();
        document.body.innerHTML = old_str;
        return false;
    }
</script>
@endsection