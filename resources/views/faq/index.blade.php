@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')
        
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.FAQs')}}</h1>

                <div class="d-flex align-items-center" style="gap:8px;">
                    <!-- <a href="{{ route('faqs.index') }}" class="btn btn-warning">
                        Reset Filters
                    </a> -->

                    @if($userPermission && $userPermission->add == 1)
                        <a href="{{ route('faqs.create') }}" class="btn btn-primary">
                            {{ __('messages.Add FAQ') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- <div class="row mb-4">

                @foreach($circles as $circle)
                    <div class="col-md-3">
                        <a href="{{ route('faqs.index', ['circle' => $circle->co_code]) }}" 
                        class="text-decoration-none">

                            <div class="card shadow-sm 
                                {{ $selectedCircle == $circle->co_code ? 'border-primary' : '' }}">
                                
                                <div class="card-body text-center">
                                    <h5 class="mb-2 font-weight-bold">
                                        {{ $circle->co_name }}
                                    </h5>

                                    <h3 class="text-primary font-weight-bold">
                                        {{ $circleCounts[$circle->co_code] ?? 0 }}
                                    </h3>

                                    <span class="badge 
                                        {{ $selectedCircle == $circle->co_code ? 'badge-primary' : 'badge-secondary' }}">
                                        {{ $selectedCircle == $circle->co_code ? 'Selected' : 'Click to View' }}
                                    </span>
                                </div>
                            </div>

                        </a>
                    </div>
                @endforeach

            </div> -->

            {{-- @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.List of FAQs')}}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('messages.Question')}}</th>
                                    <th>{{__('messages.Answer')}}</th>
                                    <th>{{__('messages.Created At')}}</th>
                                    <th>{{__('messages.Updated At')}}</th>
                                    @if($userPermission &&  ($userPermission->edit == 1 || $userPermission->delete == 1))
                                    <th>{{__('messages.Action')}}</th>
                                @endif       
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($faqs as $faq)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $faq->question }}</td>
                                        <td>{{ $faq->answer }}</td>
                                        <td>{{ date('d/m/Y H:i:s', strtotime($faq->created_at)) }}</td>
                                        <td>{{ date('d/m/Y H:i:s', strtotime($faq->updated_at)) }}</td>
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

@section('scripts')

<script>
$(document).ready(function () {

    $(".circle-card").click(function (e) {
        e.preventDefault();

        let circle = $(this).data("circle");

        $.ajax({
            url: "{{ route('faqs.index') }}",
            type: "GET",
            data: { circle: circle },
            success: function (response) {
                $("#faq-table-body").html(response);
            }
        });

    });

});

</script>

@endsection