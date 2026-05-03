@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')

        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">SNMP Report</h1>
            </div>

            <!-- Filters Form -->
            <form method="GET" action="{{ route('devices.index') }}" class="mb-4">
                <div class="row">

                    <!-- Network Filter -->
                    <div class="col-md-3 mb-2">
                        <select name="network" class="form-control">
                            <option value="">-- Select Network --</option>
                            <option value="ishaan" {{ request('network')=='ishaan' ? 'selected':''}}>Ishaan</option>
                            <option value="airtel" {{ request('network')=='airtel'?'selected':'' }}>Airtel</option>
                            <option value="jio" {{ request('network')=='jio'?'selected':'' }}>Jio</option>
                            <option value="bsnl" {{ request('network')=='bsnl'?'selected':'' }}>BSNL</option>
                        </select>
                    </div>

                    <!-- From Date -->
                    <div class="col-md-3 mb-2">
                        <input type="datetime-local" name="from_date" class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <!-- To Date -->
                    <div class="col-md-3 mb-2">
                        <input type="datetime-local" name="to_date" class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('devices.index', request()->all()) }}" class="btn btn-success">
                            Download Excel
                        </a>
                    </div>
                </div>
            </form>


        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection
