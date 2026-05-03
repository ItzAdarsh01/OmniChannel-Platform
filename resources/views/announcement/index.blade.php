@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Announcements')}}</h1>
                @if($userPermission && $userPermission->add == 1)
                <a href="{{ route('announcements.create') }}" class="btn btn-primary">{{__('messages.Add Announcement')}}</a>
                @endif
            </div>
            {{-- @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of Announcements')}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Title')}}</th>
                                    <th>{{__('messages.Description')}}</th>
                                    <th>{{__('messages.Created By')}}</th>
                                    <th>{{__('messages.Created At')}}</th>
                                    @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                    <th>{{__('messages.Action')}}</th>
                                @endif  
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($announcements as $announcement)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $announcement->title }}</td>
                                        <td>{{ $announcement->description }}</td>
                                        <td>{{ $announcement->creator->name ?? ''}}</td>
                                       <td>{{ $announcement->created_at->format('d-m-Y H:i:s') }}</td>

                                        @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                        <td>
                                            <!-- Check if the user has permission to edit -->
                                            @if($userPermission && $userPermission->edit == 1)
                                            <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-success btn-sm">Edit</a>
                                            @endif
                                             <!-- Check if the user has permission to delete -->
                                            @if($userPermission && $userPermission->delete == 1)
                                            <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                            @endif
                                            
                                        </td>
                                        @endif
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