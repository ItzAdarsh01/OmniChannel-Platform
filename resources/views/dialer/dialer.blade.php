@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }

    /* Ensure the iframe fills the remaining vertical space */
    .dialer-container {
        width: 100%;
        height: calc(100vh - 150px); /* Adjust 150px based on your topbar/footer height */
        border: none;
        overflow: hidden;
    }

    .dialer-iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

@section('dynamic_page')

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid p-0"> <!-- p-0 removes padding for a flush look -->
            <div class="dialer-container">
                <iframe 
                    src="http://49.50.73.170/cyserve/welcome.php" 
                    title="Dialer Project"
                    class="dialer-iframe"
                    allow="microphone; camera; autoplay">
                </iframe>
            </div>
        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

<script>
    function resetFilters() {
        window.location.href = "{{ route('emailmessage') }}";
    }
    $('#overlaysExcel').hide();
</script>

@endsection