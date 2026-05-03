@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Create New FAQ')}}</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.FAQ Details')}}</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('faqs.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="question">{{__('messages.Question')}}:</label>
                            <input type="text" id="question" name="question" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="answer">{{__('messages.Answer')}}:</label>
                            <textarea id="answer" name="answer" class="form-control" rows="3" required></textarea>
                        </div>

                        {{-- <div class="form-group">
                            <label for="circle">Circle Name:</label>
                            <select id="circle" name="circle" class="form-control">
                                <option value="">Select Circle</option>
                            </select>
                        </div> --}}

                        <button type="submit" class="btn btn-primary">{{__('messages.Save FAQ')}}</button>
                        <a href="{{ route('faqs.index') }}" class="btn btn-secondary">{{__('messages.Cancel')}}</a>
                    </form>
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
    $.ajax({
        url: "/api/get-co-names",
        type: "GET",
        success: function (data) {
            $.each(data, function (co_code, co_name) {
                $("#circle").append(
                    `<option value="${co_code}">${co_name}</option>`
                );
            });
        },
        error: function (xhr) {
            console.log("Error:", xhr.responseText);
        }
    });
});
</script>

@endsection