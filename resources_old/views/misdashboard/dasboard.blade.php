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
  </style>
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h2>MIS Dashboard Report</h2>
                <p class="text-muted">Updated: <span id="todayDate"></span></p>
            </div>
                <!-- KPI Cards -->
                <div class="row text-center">
                    <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="kpi-value text-primary">{{ $totalComplaints??'N/A' }}</div>
                        <div class="kpi-label">Total Complaints</div>
                    </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card">
                            <div class="kpi-value text-warning">{{ $complaintsPendingToAssign??'N/A' }}</div>
                            <div class="kpi-label">Pending</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card">
                            <div class="kpi-value text-success">{{ $complaintsResolved??'N/A' }}</div>
                            <div class="kpi-label">Resolved</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card">
                            <div class="kpi-value text-danger">{{ $complaintsClosed??'N/A' }}</div>
                            <div class="kpi-label">Closed</div>
                        </div>
                    </div>
                </div>
                <!-- Charts -->
            <div class="row">
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Stacked Bar - Daily Summary</h5>
                        <canvas id="stackedBarChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Line Chart - Monthly Complaints</h5>
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Bar Chart - Department Complaints</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Pie Chart - Complaint Types</h5>
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Doughnut Chart - Status Breakdown</h5>
                        <canvas id="doughnutChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Radar Chart - Agent Performance</h5>
                        <canvas id="radarChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Polar Area - Region-wise Load</h5>
                        <canvas id="polarChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Bubble Chart - Complaint Size</h5>
                        <canvas id="bubbleChart"></canvas>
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
const lineCtx = document.getElementById("lineChart");
const barCtx = document.getElementById("barChart");
const pieCtx = document.getElementById("pieChart");
const doughnutCtx = document.getElementById("doughnutChart");
const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
const openData = @json(array_values($chartData['Open'] ?? []));
const resolvedData = @json(array_values($chartData['Resolved'] ?? []));
// Stacked Bar
new Chart(document.getElementById("stackedBarChart"), {
    type: 'bar',
    data: {
        labels: days,
        datasets: [
            {
                label: 'Open',
                data: openData,
                backgroundColor: '#ffc107'
            },
            {
                label: 'Resolved',
                data: resolvedData,
                backgroundColor: '#198754'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            x: { stacked: true },
            y: { stacked: true }
        }
    }
});
 // Line Chart
 new Chart(document.getElementById("lineChart"), {
  type: 'line',
  data: {
    labels: @json($labels),
    datasets: [{
      label: 'Complaints',
      data: @json($data),
      borderColor: '#007bff',
      backgroundColor: 'rgba(0,123,255,0.1)',
      fill: true,
      tension: 0.3
    }]
  }
});

  // Bar Chart
  new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
      labels: ['HR', 'IT', 'Support'],
      datasets: [{
        label: 'Complaints',
        data: [40, 60, 100],
        backgroundColor: ['#dc3545', '#ffc107', '#28a745']
      }]
    }
  });

  // Pie Chart
  new Chart(document.getElementById("pieChart"), {
    type: 'pie',
    data: {
      labels: ['Technical', 'Service', 'Billing'],
      datasets: [{
        data: [120, 90, 50],
        backgroundColor: ['#0dcaf0', '#6f42c1', '#20c997']
      }]
    }
  });

  // Doughnut Chart
  new Chart(document.getElementById("doughnutChart"), {
    type: 'doughnut',
    data: {
      labels: @json($statusLabels),
      datasets: [{
        data: @json($statusCounts),
        backgroundColor: @json($statusColors)
      }]
    }
});

  // Radar Chart
  new Chart(document.getElementById("radarChart"), {
    type: 'radar',
    data: {
      labels: ['Speed', 'Accuracy', 'Resolution', 'Communication', 'Follow-up'],
      datasets: [{
        label: 'Agent A',
        data: [80, 85, 90, 70, 75],
        backgroundColor: 'rgba(13,202,240,0.2)',
        borderColor: '#0dcaf0'
      }]
    }
  });

  // Polar Area
  new Chart(document.getElementById("polarChart"), {
    type: 'polarArea',
    data: {
      labels: ['North', 'South', 'East', 'West'],
      datasets: [{
        data: [100, 80, 60, 90],
        backgroundColor: ['#0d6efd', '#6610f2', '#6f42c1', '#d63384']
      }]
    }
  });

  // Bubble Chart
  new Chart(document.getElementById("bubbleChart"), {
    type: 'bubble',
    data: {
      datasets: [{
        label: 'Complaint Size',
        data: [
          {x: 10, y: 20, r: 10},
          {x: 15, y: 10, r: 15},
          {x: 20, y: 30, r: 8}
        ],
        backgroundColor: '#6610f2'
      }]
    }
  });
</script>
@endsection