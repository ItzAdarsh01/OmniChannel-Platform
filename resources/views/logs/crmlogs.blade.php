@extends('main')

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.CRM Logs Report')}}</h6>
                    <a href="{{ url()->previous() }}" class="btn btn-success">
                        ← Back
                    </a>
                </div>
                <div class="card-header py-3">
                    
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('crm_logs.export') }}" class="mb-4">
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
                            <!-- Download Excel Button -->
                            <div class="col-md-3 d-flex align-items-end mt-3">
                                <button type="submit" class="btn btn-success w-100">
                                    {{ __('Download Excel') }}
                                </button>
                            </div>
                        </div>
                    </form>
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


