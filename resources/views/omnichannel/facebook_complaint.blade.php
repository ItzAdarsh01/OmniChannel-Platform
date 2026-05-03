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
</style>

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')

        <div class="container-fluid">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Omnichannel - Facebook</h4>

                <!-- Raise Ticket Button -->
                <button class="btn btn-danger" onclick="openTicketPopup()">
                    Raise Ticket
                </button>
            </div>

            <!-- Facebook Open Button -->
            <div class="text-center mt-5">
                <a href="https://www.facebook.com/profile.php?id=61572417540509" 
                   target="_blank" 
                   class="btn btn-primary">
                   Open Facebook Page
                </a>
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


