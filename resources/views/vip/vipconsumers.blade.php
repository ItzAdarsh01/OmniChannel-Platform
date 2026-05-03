@extends('main')

@section('dynamic_page')

<style>
    .file-ab{
        background: #e2eaff;
        padding: 3px;
        border: 1px solid #4e73df;
        border-radius: 4px;
    }
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')
        
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">VIP/Notorious Customer</h1>

                <!-- Check if the user has permission to add -->
                {{-- @if($userPermission && $userPermission->add == 1)
                    <a href="{{ route('faqs.create') }}" class="btn btn-primary">Add FAQ</a>
                @endif --}}
            </div>
            @if(session()->has('inserted') || session()->has('dialer_error'))
                <div class="alert alert-success">
                    <strong>Upload Summary:</strong><br>

                    Inserted: {{ session('inserted') ?? 0 }} <br>
                    Skipped: {{ session('skipped') ?? 0 }} <br>

                    @if(session('dialer_response'))
                        <br><strong>Dialer:</strong><br>
                        Inserted: {{ session('dialer_response.inserted') ?? 0 }} <br>
                        Skipped: {{ session('dialer_response.skipped') ?? 0 }}
                    @endif

                    @if(session('dialer_error'))
                        <br><span style="color:red;">
                            Error: {{ session('dialer_error') }}
                        </span>
                    @endif
                </div>
            @endif
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">List of Customers</h6>
                </div>
                
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between">
                        <a href="{{ route('vip.download') }}" class="btn btn-success">
                            Download Excel Format
                        </a>
                        <form action="{{ route('vip.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="file" required class="file-ab">
                            <button type="submit" class="btn btn-primary">
                                Upload Excel
                            </button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <!-- <th>Customer Name</th> -->
                                    <th>{{__('messages.Type')}}</th>
                                    <th>{{__('messages.Status')}}</th>

                                    {{-- @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                    <th>{{__('messages.Modules')}}Actions</th>
                                @endif        --}}
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach($faqs as $faq)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $faq->question }}</td>
                                        <td>{{ $faq->answer }}</td>
                                        @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                        <td>
                                            <!-- Check if the user has permission to edit -->
                                            @if($userPermission && $userPermission->edit == 1)
                                                <a href="{{ route('faqs.edit', $faq->id) }}" class="btn btn-success btn-sm">Edit</a>
                                            @endif
                                            <!-- Check if the user has permission to delete -->
                                            @if($userPermission && $userPermission->delete == 1)
                                                <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            @endif
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach --}}
                                @foreach($vip_cons as $cons )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cons->mobile_no }}</td>
                                    <!-- <td>{{ $cons->consumer_no }}</td> -->
                                    <td>
                                    @if($cons->type == 1)
                                                    VIP
                                                @elseif($cons->type == 2)
                                                    Notorious
                                                @else
                                                    None
                                                @endif
                                    </td>
                                    <td>{{ $cons->status }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection