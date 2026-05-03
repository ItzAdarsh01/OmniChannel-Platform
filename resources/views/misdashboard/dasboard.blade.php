@extends('main')

@section('dynamic_page')

<style>
.dashboard-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.kpi-value { font-size: 2rem; font-weight: bold; }
.kpi-label { color: #6c757d; }
</style>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

@include('layouts.topbar')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>SLA Dashboard Report</h2>

        <div class="d-flex align-items-center">
            <form method="GET" id="slaForm" class="mr-3">
                <select name="sla" class="form-control" onchange="this.form.submit()">
                    <option value="">All SLA</option>
                    @foreach($slas as $sla)
                        <option value="{{ $sla->id }}" {{ request('sla') == $sla->id ? 'selected' : '' }}>
                            {{ $sla->name }} ({{ $sla->sla_time }}h)
                        </option>
                    @endforeach
                </select>
            </form>

            <span class="text-muted" id="todayDate"></span>
        </div>
    </div>

    <!-- KPI -->
    <div class="row text-center">
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="kpi-value text-primary">{{ $totalComplaints }}</div>
                <div class="kpi-label">Total</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="kpi-value text-success">{{ $complaintsResolved }}</div>
                <div class="kpi-label">Resolved</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="kpi-value text-danger">{{ $complaintsClosed }}</div>
                <div class="kpi-label">Closed</div>
            </div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="row">

        <!-- BAR -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <h5>SLA Distribution</h5>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- PIE -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <h5>Status Distribution</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

</div>
</div>

@include('layouts.footer')
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.getElementById("todayDate").innerText = new Date().toLocaleDateString();

/* BAR CHART */
new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
        labels: @json($barLabels),
        datasets: [
            {
                label: 'Resolved',
                data: @json($barResolved),
                backgroundColor: '#198754'
            },
            {
                label: 'Closed',
                data: @json($barClosed),
                backgroundColor: '#dc3545'
            }
        ]
    }
});

/* PIE CHART */
new Chart(document.getElementById("pieChart"), {
    type: 'pie',
    data: {
        labels: @json($pieLabels),
        datasets: [{
            data: @json($pieData),
            backgroundColor: ['#198754','#dc3545']
        }]
    }
});
</script>
@endsection