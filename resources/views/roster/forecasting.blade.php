@extends('main')

<style>
.wfm-container {padding:20px;}
.wfm-card {background:#fff; padding:20px; border-radius:10px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.wfm-grid {display:grid; grid-template-columns: repeat(4,1fr); gap:15px;}
.wfm-card label {font-size:13px; color:#555;}
.wfm-card input, .wfm-card select {width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:6px;}
.btn-primary {background:#3498db; color:#fff;}
.btn-success {background:#2ecc71; color:#fff;}
.table {width:100%; border-collapse: collapse; margin-top:10px;}
.table th, .table td {border:1px solid #ddd; padding:8px; text-align:center;}
.table th {background:#ecf0f1;}
.chart-grid {display:grid; grid-template-columns:1fr 1fr; gap:20px;}
canvas {max-height:320px;}
</style>

@section('dynamic_page')

<div class="container-fluid mt-4 px-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Calls Forecasting Module</h3>
    </div>

    <div class="row">
    <div class="col-12">

<div class="wfm-card">
    <h4>Forecast Configuration</h4>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/forecast/store') }}">
        @csrf

        <div class="wfm-grid">

            <!-- Campaign -->
            <div>
                <label>Campaign</label>
                <select name="campaign" required>
                    <option value="TESTINB">TESTINB</option>
                </select>
            </div>

            <!-- Channel -->
            <div>
                <label>Channel</label>
                <select name="channel" required>
                    <option value="Voice">Voice</option>
                    <option value="Email">Email</option>
                </select>
            </div>

            <!-- Start Date -->
            <div>
                <label>Start Date</label>
                <input type="date" name="start_date" required>
            </div>

            <!-- End Date -->
            <div>
                <label>End Date</label>
                <input type="date" name="end_date" required>
            </div>

            <!-- Seasonality -->
            <div>
                <label>Seasonality Factor (%)</label>
                <input type="number" name="seasonality_factor" required>
            </div>

            <!-- Peak Hour -->
            <div>
                <label>Peak Hour</label>
                <input type="time" name="peak_hour" required>
            </div>

           <div>
                <label>Total Forecast Volume</label>
                <input type="text" name="total_volume" placeholder="Enter total forecast volume">
            </div>

            <div>
                <label>Average Daily Volume</label>
                <input type="text" name="avg_daily_volume" placeholder="Enter average daily volume">
            </div>

            <div>
                <label>Peak Volume</label>
                <input type="text" name="peak_volume" placeholder="Enter peak volume">
            </div>

        </div>

        <br>

        <button type="submit" class="btn btn-primary">
            Submit Forecast
        </button>

    </form>
</div>

            <!-- Summary -->
            {{-- <div class="wfm-card">
                <h4>Forecast Summary</h4>
                <div class="wfm-grid">
                    <div><label>Total Forecast Volume</label><input type="text" value="12000" readonly></div>
                    <div><label>Average Daily Volume</label><input type="text" value="1500" readonly></div>
                    <div><label>Peak Volume</label><input type="text" value="250" readonly></div>
                    <div><label>Peak Hour</label><input type="text" value="11:00 AM" readonly></div>
                </div>
            </div> --}}

            <!-- Table -->
            <div class="wfm-card">
                <h4>Volume Forecast Table</h4>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Date Range</th>
                            {{-- <th>Channel</th> --}}
                            <th>Peak Hour</th>
                            <th>Forecast Volume</th>
                            <th>Avg Daily Volume</th>
                            <th>Peak Volume</th>
                            <th>Actual Volume</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($forecastData as $data)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($data->start_date)->format('d-M-Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($data->end_date)->format('d-M-Y') }}
                                </td>
                                {{-- <td>{{ $data->channel }}</td> --}}

                                <td>
                                    {{ date('h:i A', strtotime($data->peak_hour)) }}
                                </td>

                                <td>{{ $data->total_volume }}</td>
                                <td>{{ $data->avg_daily_volume }}</td>
                                <td>{{ $data->peak_volume }}</td>
                                <td>{{ $data->actual_volume }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No data found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Charts -->
            <div class="chart-grid">
                <div class="wfm-card">
                    <h4>Forecast vs Actual</h4>
                    <canvas id="forecastChart"></canvas>
                </div>
                <div class="wfm-card">
                    <h4>Channel Distribution</h4>
                    <canvas id="channelChart"></canvas>
                </div>
            </div>

        </div>

    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('forecastChart'), {
 type:'line',
 data:{
   labels:['09:00','10:00','11:00'],
   datasets:[
     {label:'Forecast',data:[120,150,200],borderColor:'#3498db'},
     {label:'Actual',data:[110,160,190],borderColor:'#2ecc71'}
   ]
 }
});

new Chart(document.getElementById('channelChart'), {
 type:'bar',
 data:{
   labels:['Voice','Email'],
   datasets:[{label:'Volume',data:[5000,7000,5000]}]
 }
});
</script>



@endsection