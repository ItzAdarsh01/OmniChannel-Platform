@extends('main')

<style>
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

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Omnichannel - Social Media</h4>

                <button class="btn btn-danger" onclick="openTicketPopup()">
                    Raise Ticket
                </button>
            </div>

            <!--  Dynamic Social Media Menu -->
            <div class="text-center mt-4 social-menu">
                @foreach($socialMedias as $media)
                    <a href="{{ $media->url }}"
                       target="_blank"
                       class="btn btn-primary">
                        <i class="fa {{ $media->icon }}"></i>
                        {{ $media->name }}
                    </a>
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
            src="https://cyfcrm.cyfuture.cloud/dashboard/complaintregister"
            style="width:100%; height:80vh; border:none;">
        </iframe>
    </div>
</div>

<script>
function openTicketPopup() {
    document.getElementById('ticketModal').style.display = 'block';
}

function closeTicketPopup() {
    document.getElementById('ticketModal').style.display = 'none';
}
</script>

@endsection