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
                <h1 class="h3 mb-0 text-gray-800">{{__('Social Media Complaints')}}</h1>
                <!-- Check if the user has permission to add -->
                
            </div>
            
        
            <!-- Modules Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('List of Social Media Complaints')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="userTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Complain No</th>
                                    <th>Twitter Id</th>
                                    <th>Username</th>
                                    <th>Content</th>
                                    <th>Tweeted At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="user-list">
                                @forelse($tickets as $index => $ticket)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{$ticket->complain_no ?? 'N/A'}}</td>
                                    <td>{{ $ticket->twitter_id ?? 'N/A'  }}</td>
                                    <td>{{ $ticket->username ?? 'N/A' }}</td>
                                    <td>{{ $ticket->content ?? 'N/A' }}</td>
                                    <td>{{ $ticket->tweeted_at ?? 'N/A' }}</td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-sm btn-success open-reply-modal"
                                                data-complain="{{ $ticket->complain_no }}"
                                                data-reply="{{ $ticket->reply_message ?? '' }}"
                                                data-toggle="modal"
                                                data-target="#replyModal">
                                            <i class="fas fa-reply"></i> Reply
                                        </button>
                                    </td>

                                    <!-- Add more fields as needed -->
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No tickets found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                                
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {!! $tickets->links('pagination::bootstrap-4') !!}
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
                    <input type="hidden" name="complain_no" id="complainNoInput">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="replyModalLabel">Post Reply</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="replyMessage">Your Reply</label>
                            <textarea name="reply_message" id="replyMessage" class="form-control" rows="4"></textarea>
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
    <script src="{{asset('js/dataTables.js')}}"></script>
    <script src="{{asset('js/dataTables.buttons.js')}}"></script>
    <script src="{{asset('js/buttons.dataTables.js')}}"></script>
    <script src="{{asset('js/jszip.min.js')}}"></script>
    <script src="{{asset('js/pdfmake.min.js')}}"></script>
    <script src="{{asset('js/vfs_fonts.js')}}"></script>
    <script src="{{asset('js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('js/buttons.print.min.js')}}"></script>
    <script src="{{asset('js/custom.js')}}"></script>

    <script>
    $(document).ready(function() {
        $('#userTable').DataTable({
            "paging": false, // disable DataTables pagination
            "info": false,
            "ordering": true, // enable column sorting
            "searching": true, // enable search box
        });

        $('.open-reply-modal').click(function() {
        let complainNo = $(this).data('complain');
        let existingReply = $(this).data('reply');
        $('#complainNoInput').val(complainNo);
        $('#replyMessage').val(existingReply);
    });
    });

   document.addEventListener('DOMContentLoaded', function() {
    const replyForm = document.getElementById('replyForm');
    if (replyForm) {
        replyForm.addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            fetch('/api/get_reply_form_details', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success == true){
                alert(data.message);
                window.location.reload();
                }
                else{
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    } else {
        console.warn("Facebook Form not found!");
    }
});


</script>

    

@endsection
