@include('partials.admin.header')

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->

    @include('partials.admin.sidebar')

    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Home</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Home</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <div class="row">
                <div class="row">
                    <!-- Pending Orders -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-2 f-w-400 text-muted">Pending Orders</h6>
                                <h4 class="mb-3">
                                    {{ $totalPendingOrders ?? 0 }}
                                    <span class="badge bg-light-danger border border-danger">
                                        <i class="ti ti-clock"></i> Due
                                    </span>
                                </h4>
                                <p class="mb-0 text-muted text-sm">Orders waiting for stitching</p>
                            </div>
                        </div>
                    </div>

                    <!-- Completed Orders -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-2 f-w-400 text-muted">Completed Orders</h6>
                                <h4 class="mb-3">
                                    {{ $totalPaidOrder ?? 0 }}
                                    <span class="badge bg-light-success border border-success">
                                        <i class="ti ti-check"></i>
                                    </span>
                                </h4>
                                <p class="mb-0 text-muted text-sm">Orders delivered this month</p>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Deliveries -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-2 f-w-400 text-muted">Today's Deliveries</h6>
                                <h4 class="mb-3">
                                    {{ $todayDeliveries ?? 0 }}
                                    <span class="badge bg-light-primary border border-primary">
                                        <i class="ti ti-truck-delivery"></i> Today
                                    </span>
                                </h4>
                                <p class="mb-0 text-muted text-sm">Suits to be delivered today</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Expense -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-2 f-w-400 text-muted">Total Expense</h6>
                                <h4 class="mb-3">
                                    {{ $totalExpense ?? 0 }}
                                    <span class="badge bg-light-warning border border-warning">
                                        <i class="ti ti-cash"></i> Pending
                                    </span>
                                </h4>
                                <p class="mb-0 text-muted text-sm">Remaining payments</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======= Bottom Small Cards Row ======= -->
                <div class="row mt-3">
                    <div class="col-md-3 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body py-2 text-center">
                                <i class="ti ti-users text-primary fs-5 mb-1"></i>
                                <h6 class="mb-0 fw-semibold">{{ $totalCustomers ?? 0 }}</h6>
                                <small class="text-muted d-block">Customers</small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Orders -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body py-2 text-center">
                                <i class="ti ti-scissors text-success fs-5 mb-1"></i>
                                <h6 class="mb-0 fw-semibold">{{ $totalOrders ?? 0 }}</h6>
                                <small class="text-muted d-block">Total Orders</small>
                            </div>
                        </div>
                    </div>

                    <!-- Suit Designs -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body py-2 text-center">
                                <i class="ti ti-shirt text-info fs-5 mb-1"></i>
                                <h6 class="mb-0 fw-semibold">{{ $totalDesignTypes ?? 0 }}</h6>
                                <small class="text-muted d-block">Suit Designs</small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Earnings -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body py-2 text-center">
                                <i class="fas fa-money-bill-wave text-warning fs-5"></i>
                                <h6 class="mb-0 fw-semibold">{{ $totalEarning ?? 0 }}</h6>
                                <small class="text-muted d-block">Total Earnings</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======= Recent Vouchers ======= -->
                <div class="col-md-12 col-xl-8 mt-3">
                    <h5 class="mb-3">Recent Vouchers</h5>
                    <div class="card tbl-card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="supplierTable" class="table table-hover table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tran#</th>
                                            <th>TYPE</th>
                                            <th>NAME</th>
                                            <th>DATE</th>
                                            <th class="text-end">TOTAL AMOUNT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($orders ?? [] as $row)
                                            <tr>
                                                <td>#{{ $row->order_no }}</td>

                                                <td>
                                                    <span class="badge bg-light-primary">
                                                        {{ ucfirst($row->status) }}
                                                    </span>
                                                </td>

                                                <td>{{ $row->customer_name }}</td>

                                                <td>{{ \Carbon\Carbon::parse($row->order_date)->format('d-M-Y') }}</td>

                                                <td class="text-end fw-semibold">
                                                    PKR {{ number_format($row->total_amount) }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No Orders Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======= Transaction History ======= -->
                <div class="col-md-12 col-xl-4 mt-3">
                    <h5 class="mb-3">Transaction History</h5>
                    <div class="card">
                        <div class="list-group list-group-flush">

                            @forelse ($payments ?? [] as $row)
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex">

                                        <!-- LEFT ICON -->
                                        <div class="flex-shrink-0">
                                            <div class="avtar avtar-s rounded-circle bg-light-primary">
                                                <i class="ti ti-cash f-18"></i>
                                            </div>
                                        </div>

                                        <!-- MID TEXT -->
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Order #{{ $row->order_no }}</h6>
                                            <p class="mb-0 text-muted">
                                                {{ \Carbon\Carbon::parse($row->entry_date)->format('d-M-Y') }}
                                            </p>
                                        </div>

                                        <!-- RIGHT AMOUNT -->
                                        <div class="flex-shrink-0 text-end">
                                            <h6 class="mb-0 text-success">
                                                PKR {{ number_format($row->amount) }}
                                            </h6>

                                            <p class="mb-0 text-muted mt-1">
                                                <strong>Method:</strong> {{ $row->method }}
                                            </p>

                                            @if (!empty($row->remarks))
                                                <small class="text-muted">
                                                    {{ $row->remarks }}
                                                </small>
                                            @endif
                                        </div>

                                    </div>
                                </a>
                            @empty
                                <div class="text-center p-3">
                                    No Transaction Found
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.footer')

</body>
<!-- [Body] end -->

</html>