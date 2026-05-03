@extends('main')

@section('dynamic_page')

<head>
    <meta http-equiv="refresh" content="30">
</head>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')
        
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">SNMP Dashboard</h1>
            </div>
        
        <!-- Filters Form -->
            <form method="GET" action="{{ route('devices.exportsnmpreport') }}" class="mb-4">
                <div class="row">

                    <!-- Network Filter -->
                    <!-- <div class="col-md-3 mb-2">
                        <select name="network" class="form-control">
                            <option value="">-- Select Network --</option>
                            <option value="ishaan" {{ request('network')=='ishaan' ? 'selected':''}}>Ishaan</option>
                            <option value="airtel" {{ request('network')=='airtel'?'selected':'' }}>Airtel</option>
                            <option value="jio" {{ request('network')=='jio'?'selected':'' }}>Jio</option>
                            <option value="bsnl" {{ request('network')=='bsnl'?'selected':'' }}>BSNL</option>
                        </select>
                    </div> -->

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
                        <!-- <button type="submit" class="btn btn-primary">Filter</button> -->
                        <button type="submit" class="btn btn-success">Download Excel</button>
                    </div>
                </div>
            </form>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100 py-2" style="min-height: 20vh;">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-lg font-weight-bold text-primary text-uppercase mb-1" style="font-size: 1.5rem;">System Uptime</div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800" style="font-size: 2.5rem;">{{ $devices[0]['uptime'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100 py-2" style="min-height: 20vh;">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-lg font-weight-bold text-success text-uppercase mb-1" style="font-size: 1.5rem;">CPU Idle</div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800" style="font-size: 2.5rem;">{{ $devices[0]['cpu'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100 py-2" style="min-height: 20vh;">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-lg font-weight-bold text-info text-uppercase mb-1" style="font-size: 1.5rem;">Free Memory</div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800" style="font-size: 2.5rem;">{{ $devices[0]['mem'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100 py-2" style="min-height: 20vh;">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-lg font-weight-bold text-warning text-uppercase mb-1" style="font-size: 1.5rem;">Last Checked</div>
                                    <div class="h3 mb-0 font-weight-bold text-gray-800" style="font-size: 2.5rem;">{{ $devices[0]['checked_at'] ?? now() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection