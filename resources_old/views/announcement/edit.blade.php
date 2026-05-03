@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Edit Announcement')}}</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Edit Announcement Details')}}</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('announcements.update', $announcement->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="title">{{__('messages.Title')}}:</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ $announcement->title}}" required>
                        </div>
                        <div class="form-group">
                            <label for="description">{{__('messages.Description')}}:</label>
                            <textarea id="description" name="description" class="form-control" rows="3" required>{{$announcement->description}}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">{{__('messages.Update Announcement')}}</button>
                        <a href="{{ route('announcements.index') }}" class="btn btn-secondary">{{__('messages.Cancel')}}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection