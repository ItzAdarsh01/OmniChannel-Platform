@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }
/* Smooth page animation */
body {
    animation: fadeInPage 0.6s ease-in-out;
}

@keyframes fadeInPage {
    from { opacity: 0; transform: translateY(10px);}
    to { opacity: 1; transform: translateY(0);}
}

/* Card Upgrade */
.card {
    border-radius: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

/* Glass effect */
.card-body {
    backdrop-filter: blur(10px);
}

/* Buttons animation */
.btn {
    border-radius: 10px;
    transition: all 0.25s ease;
}

.btn:hover {
    transform: scale(1.05);
}

/* Post cards */
.post-card {
    border-radius: 14px;
    padding: 15px;
    margin-bottom: 15px;
    background: linear-gradient(135deg, #f8f9fc, #ffffff);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.post-card:hover {
    transform: translateY(-5px) scale(1.01);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}

/* Glow effect on hover */
.post-card::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(120deg, transparent, rgba(0,123,255,0.2), transparent);
    top: 0;
    left: -100%;
    transition: 0.5s;
}

.post-card:hover::before {
    left: 100%;
}

/* Link style */
.view-link {
    display: inline-block;
    margin-top: 10px;
    color: #4e73df;
    font-weight: 600;
    transition: 0.3s;
    font-size:18px;
}

.view-link:hover {
    color: #224abe;
    transform: translateX(5px);
}

/* Input animation */
input.form-control {
    border-radius: 10px;
    transition: all 0.3s ease;
}

input.form-control:focus {
    box-shadow: 0 0 10px rgba(78,115,223,0.3);
    border-color: #4e73df;
}

/* Spinner upgrade */
.cv-spinner {
    display: flex;
    justify-content: center;
    align-items: center;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid rgba(0,0,0,0.1);
    border-top: 4px solid #4e73df;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.post-card {
    font-size: 22px; /* overall increase */
}

.post-card div {
    font-size: 20px;
    font-weight: 600;
    line-height: 1.6;
    color: #2c2c2c;
}
@keyframes spin {
    100% { transform: rotate(360deg); }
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
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Facebook Posts </h1>
            </div>

            <!-- Table Card -->
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Cyfuture Facebook Page</h6>
                </div>

                {{-- Filters --}}
                
                <div class="card-body">
                     <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">Posts List</h2>
                        <a href="/facebook/sync-posts" class="btn btn-success">Refresh Posts</a>
                    </div>

                    @foreach($posts as $post)
                        <div class="post-card">

                            <div style="font-size:20px; font-weight:500;">
                                {{ $post->message ?? 'No text available' }}
                            </div>

                            {{-- <a class="view-link" href="{{ url('/facebook/comments/'.$post['id']) }}">
                                View Comments →
                            </a> --}}
                            {{-- <a href="/facebook/sync-comments/{{ $post->fb_post_id }}">Refresh Comments</a>
                            <br> --}}
                            <a href="/facebook/comments/{{ $post->fb_post_id }}">View Comments
                            <span class="comment-badge">
                                ({{ $post->open_comments_count }})
                            </span></a>

                            <div id="bird-container">
                                <div class="bird"></div>
                            </div>

                        </div>
                    @endforeach
                </div>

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
        window.location.href = "{{ route('ivrdata') }}";
    }
    $('#overlaysExcel').hide();

</script>
<script>
// Smooth loading overlay
$(document).ready(function() {
    $('#formSubmit').on('submit', function() {
        $('#overlaysExcel').fadeIn();
    });

    $('.post-card').hover(function() {
        $(this).css("cursor", "pointer");
    });
});

// Reset animation
function resetFilters() {
    document.body.style.opacity = 0;
    setTimeout(() => {
        window.location.href = "{{ route('ivrdata') }}";
    }, 200);
}
</script>

@endsection
