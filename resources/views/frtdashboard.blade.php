@extends('main')

@section('dynamic_page')
<style>
    body {
      background-color: #f8f9fa;
    }
    .dashboard-card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .kpi-value {
      font-size: 2rem;
      font-weight: bold;
    }
    .kpi-label {
      color: #6c757d;
    }
    .chart-container {
      position: relative;
      height: 300px;
    }
    .dashboard-card canvas {
        width: 100% !important;
        max-width: 400px;      /* limit width for balance */
        height: auto !important;
        aspect-ratio: 1 / 1;   /* maintain circular shape */
    }
</style>
  </style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h2>FRT Dashboard Report</h2>
                <p class="text-muted">Updated: <span id="todayDate"></span></p>
            </div>
            <!-- 🔹 Filter Form -->
            <div id="overlaysExcel"><div class="cv-spinner"><span class="spinner"></span></div></div> 
            <form id="formSubmit" method="GET" action="{{ route('frt.dashboard') }}" class="row mb-4 align-items-end">
                <div class="col-md-3">
                    <label for="from_date">From Date</label>
                    <input type="text" name="from_date" id="from_date" class="form-control datepicker"
                          value="{{ old('from_date', $old_from ?? '') }}" placeholder="DD/MM/YYYY">
                </div>

                <div class="col-md-3">
                    <label for="to_date">To Date</label>
                    <input type="text" name="to_date" id="to_date" class="form-control datepicker"
                          value="{{ old('to_date', $old_to ?? '') }}" placeholder="DD/MM/YYYY">
                </div>

                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="margin-right:10px;">Filter</button>
                    <button type="button" class="btn btn-success" style="margin-right:10px;" onclick="resetFilters()">Reset</button>
                    <button type="button" class="btn btn-success" onclick="excelExport()">Excel</button>
                </div>
            </form>


                <!-- KPI Cards -->
                <div class="row text-center">
                    <div class="col-md-3">
                    <div class="dashboard-card flex-column">
                        <div class="kpi-value text-primary">{{ $frtComplaintsCount ?? 'N/A' }}</div>
                        <div class="kpi-label">Total FRT Complaints</div>
                    </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card flex-column">
                            <div class="kpi-value text-warning">{{ $frtComplaintsPendingCount??'N/A' }}</div>
                            <div class="kpi-label">FRT Complaints Pending to Resolve</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card flex-column">
                            <div class="kpi-value text-success">{{ $frtComplaintsResolvedCount??'N/A' }}</div>
                            <div class="kpi-label">FRT Complaints Resolved</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card flex-column">
                            <div class="kpi-value text-danger">{{ $frtComplaintsClosedCount??'N/A' }}</div>
                            <div class="kpi-label">FRT Complaints Closed</div>
                        </div>
                    </div>
                </div>
                <!-- Charts -->
            <div class="row">
                <div class="col-md-6">
                    <div class="dashboard-card flex-column">
                        <h5>Complaint Status</h5>
                        <canvas id="stackedBarChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card flex-column">
                        <h5>Complaints by Area Type</h5>
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

{{-- @if(request('from_date') && request('to_date'))
<div class="dashboard-card mt-4">
    <h5>FRT Complaint Summary ({{ request('from_date') }} to {{ request('to_date') }})</h5>
    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th>Metric</th>
                <th>Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Urban Complaints</td>
                <td>{{ $urbanComplaintsCount ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Total Rural Complaints</td>
                <td>{{ $ruralComplaintsCount ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Urban Resolved within 2 Hours</td>
                <td>{{ $urbanResolvedWithin2Hr ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Rural Resolved within 4 Hours</td>
                <td>{{ $ruralResolvedWithin4Hr ?? 'N/A' }}</td>
            </tr>
            <tr class="table-danger">
                <td>Total Penalty (₹50 per delay)</td>
                <td><b>₹{{ $penalty ?? 0 }}</b></td>
            </tr>
        </tbody>
    </table>
</div>
@endif --}}

@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {


    window.resetFilters = function() {
        window.location.href = "{{ route('frt.dashboard') }}"; // Redirect without filters
    }
    $('#overlaysExcel').hide();
    window.excelExport = function() {
        const params = $('#formSubmit').serialize();
        $('#overlaysExcel').show();
        setTimeout(function () {
            const url = "{{ route('export.frtdashboard') }}";
            window.location.href = `${url}?${params}`;
            setTimeout(() => $('#overlaysExcel').hide(), 2000);
        }, 500);
    }


    // Values from Laravel Controller
    const pendingCount = {{ $frtComplaintsPendingCount ?? 0 }};
    const resolvedCount = {{ $frtComplaintsResolvedCount ?? 0 }};
    const urbanCount = {{ $urbanComplaintsCount ?? 0 }};
    const ruralCount = {{ $ruralComplaintsCount ?? 0 }};

    // ========================
    // Bar Chart (Pending vs Resolved)
    // ========================
    const barCtx = document.getElementById("stackedBarChart").getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['FRT Complaints'], // X-axis label
            datasets: [
                {
                    label: 'Pending Complaints',
                    data: [pendingCount],
                    backgroundColor: '#ffc107' // yellow
                },
                {
                    label: 'Resolved Complaints',
                    data: [resolvedCount],
                    backgroundColor: '#198754' // green
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'FRT Complaints Status'
                },
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                x: {
                    stacked: false // stacked = false for grouped bars
                },
                y: {
                    stacked: false,
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Complaints'
                    }
                }
            }
        }
    });

    // ========================
    // Pie Chart (Urban vs Rural)
    // ========================
    const pieCtx = document.getElementById("pieChart").getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Urban Complaints', 'Rural Complaints'],
            datasets: [{
                data: [urbanCount, ruralCount],
                backgroundColor: ['#0d6efd', '#dc3545'], // blue & red
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Complaints by Area'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});
</script>

</script>
@endsection