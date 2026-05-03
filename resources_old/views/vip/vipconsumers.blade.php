@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')
        
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.VIP/Notorious Consumer')}}</h1>

                <!-- Check if the user has permission to add -->
                {{-- @if($userPermission && $userPermission->add == 1)
                    <a href="{{ route('faqs.create') }}" class="btn btn-primary">Add FAQ</a>
                @endif --}}
            </div>
            {{-- @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Consumers')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Mobile Number')}}</th>
                                    <th>{{__('messages.Consumer Number')}}</th>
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
                                    <td>{{ $cons->consumer_no }}</td>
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