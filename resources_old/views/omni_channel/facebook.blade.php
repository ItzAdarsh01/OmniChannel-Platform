@extends('main')
 <link href="{{asset('css/dataTables.dataTables.css')}}" rel="stylesheet">
 <link href="{{asset('css/buttons.dataTables.css')}}" rel="stylesheet">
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
                <h1 class="h3 mb-0 text-gray-800">{{__('Facebook Complaints')}}</h1>
                <!-- Check if the user has permission to add -->
                
            </div>
            
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('List of Facebook Complaints')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        
                        <table class="table table-bordered" id="fbTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Sender ID</th>
                                    <th>Message</th>
                                    <th>Received At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="fb-list">
                                @forelse($messages as $index => $message)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $message->sender_id }}</td>
                                        <td>{{ $message->message }}</td>
                                        <td>{{ \Carbon\Carbon::parse($message->message_time)->format('d M Y, h:i A') }}</td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-success open-reply-modal"
                                                data-message-id="{{ $message->id }}"
                                                data-sender-id="{{ $message->sender_id }}"
                                                data-toggle="modal"
                                                data-target="#replyModal">
                                                <i class="fas fa-reply"></i> Reply
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">No messages found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                                
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {!! $messages->links('pagination::bootstrap-4') !!}
                            </div>
                    </div>
                </div>
            </div>
        
        </div>
        
        <!-- /.container-fluid -->

        <!-- Reply Modal -->
         <div class="modal fade" id="replyModal" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
           <form id="replyForm">
                @csrf
                <input type="hidden" name="message_id" id="messageIdInput">
                <input type="hidden" name="sender_id" id="senderIdInput">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Post Reply</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="replyMessage">Your Reply</label>
                            <textarea name="reply_text" id="replyMessage" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
             </div>
            </div>



    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        // Reply button click
        $('.open-reply-modal').on('click', function () {
            var messageId = $(this).data('message-id');
            var senderId = $(this).data('sender-id');

            // console.log(senderId);
            $('#messageIdInput').val(messageId);
            $('#senderIdInput').val(senderId);
            $('#replyMessage').val('');
        });

        // Submit reply form
        $('#replyForm').on('submit', function (e) {
            e.preventDefault();

            $.ajax({
                url: "{{route('facebook.reply') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function (res) {
                    alert('Reply sent successfully!');
                    $('#replyModal').modal('hide');
                    location.reload();
                },
                error: function (err) {
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
@endsection
