@extends('adminlte::page')

@section('title', 'E-commerce Dashboard')

@section('content_header')
    <div class="content-header-wrapper p-2">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="dashboard-title">
                <h1 class="m-0 text-dark d-flex align-items-center">
                    <i class="fas fa-tachometer-alt text-primary mr-2"></i>
                    E-commerce Dashboard
                    <span class="badge badge-primary ml-2 px-2 py-1" style="font-size: 12px;">Live</span>
                </h1>
                <p class="text-muted mb-0 mt-1" style="font-size: 14px;">
                    <i class="far fa-clock mr-1"></i> Last updated: <span id="lastUpdate">{{ now()->format('M d, Y h:i A') }}</span>
                </p>
            </div>
            <div class="dashboard-controls d-flex align-items-center mt-3 mt-md-0">
                <div class="date-range-wrapper mr-2 position-relative">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-primary border-primary text-white">
                                <i class="far fa-calendar-alt"></i>
                            </span>
                        </div>
                        <select id="dateRange" class="form-control border-primary text-primary font-weight-bold" style="min-width: 150px;">
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month" selected>This Month</option>
                            <option value="year">This Year</option>
                        </select>
                    </div>
                </div>
                <button id="refreshDashboard" class="btn btn-primary d-flex align-items-center">
                    <i class="fas fa-sync-alt mr-1"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    <style>
        .content-header-wrapper {
            transition: all 0.3s ease;
        }
        .content-header-wrapper:hover {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1) !important;
        }
        #dateRange {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        #dateRange:hover {
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.15);
        }
        #refreshDashboard {
            transition: all 0.3s ease;
            font-weight: 500;
        }
        #refreshDashboard:hover {
            transform: scale(1.02);
        }
        #refreshDashboard:active {
            transform: scale(0.98);
        }
        .badge {
            transition: all 0.3s ease;
        }
        .dashboard-title:hover .badge {
            transform: scale(1.1);
        }
        @media (max-width: 768px) {
            .dashboard-controls {
                width: 100%;
                justify-content: space-between;
            }
            .date-range-wrapper {
                flex-grow: 1;
                margin-right: 1rem !important;
            }
        }
    </style>
@stop

@section('content')
<div class="row">
    <!-- Card 1 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $newOrders }}</h3>
                <p>New Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>₹{{ number_format($revenue/1000, 1) }}K</h3>
                <p>Revenue</p>
            </div>
            <div class="icon">
                <i class="fas fa-rupee-sign"></i>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $newCustomers }}</h3>
                <p>New Customers</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalProducts }}</h3>
                <p>Products</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $visitors }}</h3>
                <p>Visitors</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Card 6 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $performance }}%</h3>
                <p>Performance</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
</div>

<!-- Row for Graphs -->
<div class="row mt-4">
    <!-- Sales Chart -->
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Sales Overview</h3>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Orders Chart -->
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Orders Overview</h3>
            </div>
            <div class="card-body">
                <canvas id="ordersChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let salesChart, ordersChart;

    function initCharts() {
        // Sales Chart
        var ctx1 = document.getElementById('salesChart').getContext('2d');
        salesChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Sales (₹)',
                    data: {!! json_encode($salesData) !!},
                    backgroundColor: 'rgba(60,141,188,0.4)',
                    borderColor: 'rgba(60,141,188,1)',
                    borderWidth: 2,
                    fill: true,
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 }
            }
        });

        // Orders Chart
        var ctx2 = document.getElementById('ordersChart').getContext('2d');
        ordersChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Orders',
                    data: {!! json_encode($ordersData) !!},
                    backgroundColor: 'rgba(40,167,69,0.7)',
                    borderColor: 'rgba(40,167,69,1)',
                    borderWidth: 1,
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 }
            }
        });
    }

    function updateLastUpdateTime() {
        const now = new Date();
        const options = { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric',
            hour: 'numeric',
            minute: 'numeric',
            hour12: true
        };
        document.getElementById('lastUpdate').textContent = now.toLocaleDateString('en-US', options);
    }

    function updateDashboard() {
        const dateRange = document.getElementById('dateRange').value;
        
        // Show loading state
        document.querySelectorAll('.small-box .inner h3').forEach(el => {
            el.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        });
        
        // Add rotation animation to refresh icon
        const refreshButton = document.getElementById('refreshDashboard');
        refreshButton.disabled = true;
        refreshButton.querySelector('.fas').classList.add('fa-spin');

        // Fetch updated data
        fetch(`/admin/dashboard/data?range=${dateRange}`)
            .then(response => response.json())
            .then(data => {
                // Update cards
                document.querySelector('.bg-info .inner h3').textContent = data.newOrders;
                document.querySelector('.bg-success .inner h3').textContent = '₹' + (data.revenue/1000).toFixed(1) + 'K';
                document.querySelector('.bg-warning .inner h3').textContent = data.newCustomers;
                document.querySelector('.bg-danger .inner h3').textContent = data.totalProducts;
                document.querySelector('.bg-primary .inner h3').textContent = data.visitors;
                document.querySelector('.bg-secondary .inner h3').textContent = data.performance + '%';

                // Update charts
                salesChart.data.labels = data.labels;
                salesChart.data.datasets[0].data = data.salesData;
                salesChart.update();

                ordersChart.data.labels = data.labels;
                ordersChart.data.datasets[0].data = data.ordersData;
                ordersChart.update();

                // Update last update time and reset refresh button
                updateLastUpdateTime();
                const refreshButton = document.getElementById('refreshDashboard');
                refreshButton.disabled = false;
                refreshButton.querySelector('.fas').classList.remove('fa-spin');
            });
    }

    // Initialize charts
    initCharts();

    // Setup event listeners
    document.getElementById('dateRange').addEventListener('change', updateDashboard);
    document.getElementById('refreshDashboard').addEventListener('click', updateDashboard);

    // Auto refresh every 5 minutes
    setInterval(updateDashboard, 300000);
</script>
@stop
