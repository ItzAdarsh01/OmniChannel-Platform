@extends('main')

<style>
body {
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn {
    from { opacity:0; transform: translateY(10px);}
    to { opacity:1; transform: translateY(0);}
}

.card {
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}
.card:hover {
    transform: translateY(-3px);
}

.comment-card {
    background: linear-gradient(135deg, #ffffff, #f8f9fc);
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.comment-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}

.comment-user {
    font-size: 16px;
    font-weight: 700;
    color: #4e73df;
}

.comment-msg {
    font-size: 18px;
    margin-top: 5px;
    line-height: 1.6;
}

.reply-box {
    margin-top: 10px;
    display: flex;
    gap: 10px;
    opacity: 0;
    transform: translateY(10px);
    transition: 0.3s;
}

.comment-card:hover .reply-box {
    opacity: 1;
    transform: translateY(0);
}

.reply-input {
    flex: 1;
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 8px 12px;
}

.reply-input:focus {
    border-color: #4e73df;
    box-shadow: 0 0 10px rgba(78,115,223,0.3);
}

.reply-btn {
    background: #4e73df;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 8px 15px;
    transition: 0.3s;
}

.reply-btn:hover {
    background: #2e59d9;
    transform: scale(1.05);
}
.custom-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
}

.custom-modal-content {
    position: relative;
    width: 90%;
    height: 90%;
    margin: 3% auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

.close-btn {
    position: absolute;
    right: 15px;
    top: 10px;
    font-size: 22px;
    cursor: pointer;
}

.social-menu a {
    margin: 5px;
}
</style>

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

@include('layouts.topbar')

<div class="container-fluid">

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Comments</h1>
    <a href="{{ route('facebookcomplaints') }}" class="btn btn-secondary">
        ← Back
    </a>
</div>

<div class="card shadow mb-4">

<div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">List of Comments</h6>
    <div>
        <!-- Refresh Button -->
        <a href="{{ url('/facebook/sync-comments/'.$postId) }}" 
           class="btn btn-success mr-2">
            Refresh Comments
        </a>

        <!-- Existing Button -->
        <button class="btn btn-danger" onclick="openTicketPopup()">
            Raise Ticket
        </button>
    </div>
    {{-- <button class="btn btn-danger" onclick="openTicketPopup()">
        Raise Ticket
    </button> --}}
</div>

   <div class="comment-alert">
    <div class="pulse-ring"></div>

    {{-- <div class="alert-content">
        💬 <strong>{{ $comments->count() }}</strong> new comments
    </div> --}}
</div>

<div class="card-body">

@foreach($comments as $comment)
    <div class="comment-card">

        <div class="comment-user">
            {{ $comment->from_name }}
        </div>

        <div class="comment-msg">
            {{ $comment->message }}
        </div>

        <form method="POST" action="{{ url('/facebook/reply') }}" class="reply-box">
            @csrf
            <input type="hidden" name="comment_id" value="{{ $comment->fb_comment_id }}">

            <input type="text" name="message" 
                class="reply-input"
                placeholder="Write reply..." required>

            <button type="submit" class="reply-btn">
                Reply
            </button>
        </form>

    </div>
@endforeach

</div>
</div>
</div>

@include('layouts.footer')

</div>
<!-- Popup Modal -->
<div id="ticketModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="close-btn" onclick="closeTicketPopup()">&times;</span>

        <iframe
            src="https://cyfcrm.cyfuture.cloud/dashboard/omnichannel/complaintregister"
            style="width:100%; height:80vh; border:none;">
        </iframe>
    </div>
</div>

</div>

<script>
$(document).ready(function(){

    $('.reply-box').on('submit', function(){
        let btn = $(this).find('button');
        btn.text('Sending...');
        btn.prop('disabled', true);

        // optional fade effect
        $('body').css('opacity', '0.7');
    });

});
function openTicketPopup() {
    document.getElementById('ticketModal').style.display = 'block';
}

function closeTicketPopup() {
    document.getElementById('ticketModal').style.display = 'none';
}
</script>

@endsection