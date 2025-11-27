@extends('admin.template.layout')




@section('content')

<div class="row">
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-success"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-success avatar-circle">
                            <i class="far fa-user"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Users</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="{{$users}}"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-info"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-info avatar-circle">
                            <i class="far fa-building"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Restaurents</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="{{$vendors}}"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-danger"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-danger avatar-circle">
                            <i class="fas fa-border-all"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Popular Food Categories</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="35"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-warning"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-warning avatar-circle">
                            <i data-eva="grid-outline"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Order</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="{{$sales}}"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-dark"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-dark avatar-circle">
                            <i class="far fa-user"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Users</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="35780"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-secondary"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-secondary avatar-circle">
                            <i class="far fa-user"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Booking's Order</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="80"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-success"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-success avatar-circle">
                            <i data-eva="credit-card-outline"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Booking Amount Today</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="80" data-prefix="AED"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-dark"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-dark avatar-circle">
                            <i data-eva="credit-card-outline"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Total Admin Commision Today</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="80" data-prefix="AED"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-warning"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-warning avatar-circle">
                            <i class="far fa-building"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Active Restaurents</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="80"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="position-relative d-inline-block avatar-progress progress-75">
                        <svg class="position-absolute top-0 start-0 progress-svg">
                            <circle class="progress-bg"></circle>
                            <circle class="progress-circle stroke-success"></circle>
                        </svg>
                        <div class="avatar size-11 avatar-label-success avatar-circle">
                            <i data-eva="credit-card-outline"></i>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="mb-3">Company Earnings</h6>
                        <h1 class="mb-0 fw-medium text-end">
                            <span data-counter="80" data-prefix="AED"></span>
                            <!--<span class="small fw-normal text-muted">/weekly</span>-->
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h5 class="card-title">Order Analytics</h5>
                
            </div>
            <div class="card-body">
                
                <div id="orderanalytics" class="apex-charts" dir="ltr"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h5 class="card-title">Order Analytics</h5>
                
            </div>
            <div class="card-body">
                
                <div
                    id="simple_dount_chart" class="apex-charts" dir="ltr"
                ></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h5 class="card-title">Top Selling Restaurents</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Head</th>
                            <th scope="col">Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>Restaurent 1</td>
                            <td>555</td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>Restaurent 2</td>
                            <td>530</td>
                        </tr>
                        <tr>
                            <th scope="row">3</th>
                            <td>Restaurent 3</td>
                            <td>519</td>
                        </tr>
                        <tr>
                            <th scope="row">4</th>
                            <td>Restaurent 4</td>
                            <td>515</td>
                        </tr>
                        <tr>
                            <th scope="row">5</th>
                            <td>Restaurent 5</td>
                            <td>503</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h5 class="card-title">Recent</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Restaurent</th>
                            <th scope="col">Bag Category</th>
                            <th scope="col">Status</th>
                            <th scope="col">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">#1</th>
                            <td>Ahmad</td>
                            <td>Restaurent 1</td>
                            <td>Bakery Bag</td>
                            <td><span class="badge badge-label-success">Delivered</span></td>
                            <td>AED 555</td>
                        </tr>
                       <tr>
                            <th scope="row">#2</th>
                            <td>Ahmad</td>
                            <td>Restaurent 2</td>
                            <td>Bakery Bag</td>
                            <td><span class="badge badge-label-warning">Pending</span></td>
                            <td>AED 555</td>
                        </tr>
                        <tr>
                            <th scope="row">#3</th>
                            <td>Ahmad</td>
                            <td>Restaurent 3</td>
                            <td>Bakery Bag</td>
                            <td><span class="badge badge-label-danger">Cancelled</span></td>
                            <td>AED 555</td>
                        </tr>
                        <tr>
                            <th scope="row">#4</th>
                            <td>Ahmad</td>
                            <td>Restaurent 4</td>
                            <td>Bakery Bag</td>
                            <td><span class="badge badge-label-warning">Pending</span></td>
                            <td>AED 555</td>
                        </tr>
                        <tr>
                            <th scope="row">#5</th>
                            <td>Ahmad</td>
                            <td>Restaurent 5</td>
                            <td>Bakery Bag</td>
                            <td><span class="badge badge-label-success">Delivered</span></td>
                            <td>AED 555</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



@stop

@section('footer')
    
@stop

@section('script')
<!-- apexcharts -->
    <script src="{{ asset('') }}admin/libs/apexcharts/apexcharts.min.js"></script>
   <!--<script src="{{ asset('') }}admin/js/dashboard/index.init.js"></script>-->
   
   <script>
    // Simple options for the chart without functions or extra formatting
        var options = {
            chart: {
                height: 310,
                toolbar: { show: false },
                zoom: { enabled: false },
                dropShadow: { enabled: true, top: 10, left: 2, blur: 4, color: "#000", opacity: 0.2 },
            },
            series: [
                {
                    name: "Confirmed",
                    type: "line",
                    data: [20000, 28500, 18000, 19800, 15500, 22200, 29000, 21200, 18800, 28600, 18000, 28000]
                },
                {
                    name: "Cancelled",
                    type: "area",
                    data: [10000, 18500, 9000, 25000, 12000, 14000, 6000, 22000, 12000, 17000, 10000, 18000]
                }
            ],
            stroke: { curve: "smooth", width: [2, 2] },
            fill: {
                type: ["solid", "gradient"],
                gradient: {
                    shade: "light",
                    type: "vertical",
                    shadeIntensity: 0.5,
                    gradientToColors: ["#388E3C"], // Color for the "Cancelled" series
                    inverseColors: true,
                    opacityFrom: 0.2,
                    opacityTo: 0,
                    stops: [0, 100]
                },
            },
            colors: ["#4CAF50", "#388E3C"], // Colors for the line and area series
            xaxis: { categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"] },
            yaxis: { min: 0 },
            markers: { size: 0 },
            legend: { show: false },
        };

        // Create and render the chart
        var revenueChart = new ApexCharts(document.querySelector("#orderanalytics"), options);
        revenueChart.render();
   
   
         var options = {
            series: [44, 55, 41, 17], // Data values for the donut chart
            chart: {
                height: 300,
                type: "donut", // Donut chart type
            },
            labels: ["Bakerey", "Deserts", "Bevrages", "Others"], // Labels for each section
            legend: {
                position: "bottom", // Position of the legend
            },
            dataLabels: {
                enabled: false, // Enable data labels inside the donut sections
                
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold',
                    colors: ['#fff'] // White text color for contrast
                },
            },
            colors: [
                 "#1B5E20",  // Dark Green
                "#388E3C",  // Medium Green
                "#4CAF50",  // Green
                "#A5D6A7"
                ], // Colors for donut sections
        };

        // Create and render the donut chart
        var chart = new ApexCharts(document.querySelector("#simple_dount_chart"), options);
        chart.render();
   </script>
@stop
