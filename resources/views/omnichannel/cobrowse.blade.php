@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }

    .iframe-container {
        width: 100%;
        height: 80vh;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
    }

    .iframe-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')

        <div class="container-fluid">

            

            <!-- IFRAME START -->
            <div class="iframe-container">
                {{-- <iframe src="https://cychat.cyfuture.cloud/" allowfullscreen></iframe> --}}
                <iframe 
                        src="https://aichatbot.nicinsure.co.in:9443/" 
                        title="AI Chatbot"
                        width="100%" 
                        height="100%" 
                        style="border: none;">
                    </iframe>
            </div>
            <!-- IFRAME END -->

        </div>

    </div>

    @include('layouts.footer')

</div>

<script>
    
</script>

@endsection