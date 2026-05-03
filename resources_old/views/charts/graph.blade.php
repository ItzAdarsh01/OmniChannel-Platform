@extends('main')
@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Data</h6>
                </div>
                <div class="card-body">
                    <div style="width: 70%; margin: 40px auto;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar', // 'line', 'pie','bar', etc.
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Monthly Data',
                data: @json($values),
                backgroundColor: '#c90150',
                borderColor: '#0056b3',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Monthly Complaint Report' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    
</script>
@endsection