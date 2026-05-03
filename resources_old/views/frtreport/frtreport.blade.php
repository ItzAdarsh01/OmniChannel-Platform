@extends('main')

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.FRT Complaints Report')}}</h6>
                    <a href="{{ url()->previous() }}" class="btn btn-success">
                        ← Back
                    </a>
                </div>
                <div class="card-header py-3">
                    
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('frtreport.export') }}" class="mb-4">
                        <div class="row">
                            <!-- From Date -->
                            <div class="col-md-3">
                                <label for="from_date">{{ __('From Date') }}</label>
                                <input type="text" id="from_date" name="from_date" class="form-control" value="{{ request()->get('from_date') }}">
                            </div>

                            <!-- To Date -->
                            <div class="col-md-3">
                                <label for="to_date">{{ __('To Date') }}</label>
                                <input type="text" id="to_date" name="to_date" class="form-control" value="{{ request()->get('to_date') }}">
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-3">
                                <label for="status">{{ __('Status') }}</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="">{{ __('Select Status') }}</option>
                                    {{-- <option value="1" {{ request()->get('status') == '1' ? 'selected' : '' }}>Open</option> --}}
                                    <option value="2" {{ request()->get('status') == '2' ? 'selected' : '' }}>Pending</option>
                                    <option value="3" {{ request()->get('status') == '3' ? 'selected' : '' }}>Resolved</option>
                                    <option value="4" {{ request()->get('status') == '4' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>

                            
                            {{-- <div class="col-md-3 mt-2">
                                <label for="agent_id">Category</label>
                                <select id="category_id" name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($category as $categorys)
                                        <option value="{{ $categorys->name }}">{{ $categorys->name }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <!-- Download Excel Button -->
                            <div class="col-md-3 d-flex align-items-end mt-3">
                                <button type="submit" class="btn btn-success w-100">
                                    {{ __('Download Excel') }}
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Optionally, you can display filtered records here if you want -->
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
@endsection

@section('scripts')
    {{-- Flatpickr CSS & JS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        flatpickr("#from_date", {
            dateFormat: "d/m/Y",
            defaultDate: "{{ request()->get('from_date') }}"
        });

        flatpickr("#to_date", {
            dateFormat: "d/m/Y",
            defaultDate: "{{ request()->get('to_date') }}"
        });
    </script>
@endsection


