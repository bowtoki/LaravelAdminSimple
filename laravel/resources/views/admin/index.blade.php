@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    {{-- Charts --}}
    <div class="row mt-6">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header" style=" align-items: center !important;"><i class="fas fa-chart-area me-1"></i>Biểu đồ số video được đăng tải</div>
                <div class="card-body"><canvas id="myAreaChart" ></canvas></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

    {{-- Font Awesome --}}
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    {{-- Chart.js v2.8.0 --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

    <script>
        // Default Chart.js global settings
        Chart.defaults.global.defaultFontFamily = '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
        Chart.defaults.global.defaultFontColor = '#292b2c';

        // Area Chart
        new Chart(document.getElementById("myAreaChart"), {
            type: 'line',
            data: {
                labels: {!! $videoLabels !!},
                datasets: [{
                    label: "Videos Uploaded.",
                    lineTension: 0.3,
                    backgroundColor: "rgba(2,117,216,0.2)",
                    borderColor: "rgba(2,117,216,1)",
                    pointRadius: 5,
                    pointBackgroundColor: "rgba(2,117,216,1)",
                    data: {!! $videoData !!},
                }],
            },
            options: {
                scales: {
                    xAxes: [{ gridLines: { display: false } }],
                    yAxes: [{ ticks: { min: 0 } }]
                },
                legend: { display: false }
            }
        });
    </script>
@endpush
