@include('partials.header')

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">

    <!-- ======= Google Font (Poppins + Inter) ======= -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --font-heading: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;
            --brand: #1e88ff;
            --border-color: #e6e9ee;
            --muted: #8a94a6;
            --heading-color: #24282f;
        }

        body, .pc-content, table, .list-group-item {
            font-family: var(--font-body);
        }

        h1, h2, h3, h4, h5, h6, .page-header-title h5 {
            font-family: var(--font-heading);
            letter-spacing: -0.01em;
        }

        /* ---- Welcome banner ---- */
        .dash-welcome {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 20px 24px;
            background: #fff;
            color: var(--heading-color);
        }

        .dash-welcome h4 {
            font-weight: 600;
            margin-bottom: 4px;
            font-size: 1.15rem;
        }

        .dash-welcome p {
            color: var(--muted);
            margin-bottom: 0;
            font-size: 0.88rem;
        }

        .dash-welcome .dash-date {
            background: #eef5ff;
            color: var(--brand);
            border-radius: 6px;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* ---- Stat cards ---- */
        .stat-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background: #ffffff;
            box-shadow: none;
            transition: border-color 0.15s ease;
        }

        .stat-card:hover {
            border-color: var(--accent, var(--brand));
        }

        .stat-card .card-body {
            padding: 16px 18px;
        }

        .stat-card .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            background: color-mix(in srgb, var(--accent, var(--brand)) 12%, #fff);
            color: var(--accent, var(--brand));
            flex-shrink: 0;
        }

        .stat-card .stat-icon i {
            line-height: 1;
        }

        .stat-card h6.stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .stat-card h3.stat-value {
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--heading-color);
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .stat-card .stat-sub {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid var(--border-color);
        }

        /* ---- Section cards ---- */
        .tbl-card, .card.tx-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            box-shadow: none;
        }

        .section-title {
            font-family: var(--font-heading);
            font-weight: 600;
            font-size: 1rem;
            color: var(--heading-color);
        }

        .section-title small {
            display: block;
            font-family: var(--font-body);
            font-weight: 400;
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 2px;
        }

        #supplierTable thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 12px;
        }

        #supplierTable tbody td {
            padding-top: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        #supplierTable tbody tr:hover {
            background-color: #f8faff;
        }

        .tx-item {
            border: none !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 14px 20px;
        }

        .tx-item:last-child {
            border-bottom: none !important;
        }

        .tx-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>

    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->

    @include('partials.sidebar')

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

            <!-- ======= Welcome Banner ======= -->
            <div class="dash-welcome d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h4>Welcome back{{ isset($authName) ? ', ' . $authName : '' }} 👋</h4>
                    <p>Here's what's happening with your hotel &amp; boutique today.</p>
                </div>
                <span class="dash-date">
                    <i class="ti ti-calendar"></i> {{ \Carbon\Carbon::now()->format('d M, Y') }}
                </span>
            </div>

            <div class="row">
                <div class="row g-3">

                    <!-- Total Rooms -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#1e88ff;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Total Rooms</h6>
                                    <h3 class="stat-value">{{ $totalRooms ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Rooms available in hotel</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-bed"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Rooms -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#2ca87f;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Available Rooms</h6>
                                    <h3 class="stat-value">{{ $availableRooms ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Ready for new bookings</p>
                                </div>
                                <div class="stat-icon">
                                   <i class="fa-solid fa-door-open"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Occupied Rooms -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#dc3545;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Occupied Rooms</h6>
                                    <h3 class="stat-value">{{ $occupiedRooms ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Currently occupied rooms</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-home"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Check-In -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#0dabc4;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Today's Check-In</h6>
                                    <h3 class="stat-value">{{ $todayCheckIn ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Guests arriving today</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-login"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Check-Out -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#e0a100;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Today's Check-Out</h6>
                                    <h3 class="stat-value">{{ $todayCheckOut ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Guests leaving today</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-logout"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Bookings -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#6c757d;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Active Bookings</h6>
                                    <h3 class="stat-value">{{ $activeBookings ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Confirmed reservations</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-calendar-event"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Guests -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#5b5fc7;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Total Guests</h6>
                                    <h3 class="stat-value">{{ $totalCustomers ?? 0 }}</h3>
                                    <p class="stat-sub mb-0">Registered hotel guests</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue -->
                    <div class="col-md-6 col-xl-3">
                        <div class="card stat-card h-100" style="--accent:#2ca87f;">
                            <div class="card-body d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="stat-label">Revenue</h6>
                                    <h3 class="stat-value">Rs. {{ number_format($totalRevenue ?? 0) }}</h3>
                                    <p class="stat-sub mb-0">Total booking earnings</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="ti ti-cash"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ======= Recent Bookings ======= -->
                <div class="col-md-12 col-xl-8 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title">
                            Recent Bookings
                            <small>Latest room reservations across the hotel</small>
                        </div>
                        <a href="{{route('bookings.index')}}" target="_blank" class="btn btn-sm btn-light-primary">View All</a>
                    </div>
                    <div class="card tbl-card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="bookingsTable" class="table table-hover table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th>Booking#</th>
                                            <th>STATUS</th>
                                            <th>GUEST</th>
                                            <th>ROOM</th>
                                            <th>CHECK-IN</th>
                                            <th class="text-end">AMOUNT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($bookings ?? [] as $row)
                                        @php
                                            $statusColors = [
                                                'pending'    => 'warning',
                                                'confirmed'  => 'success',
                                                'cancelled'  => 'danger',
                                                'checked_in' => 'info',
                                                'checked_out'=> 'secondary',
                                            ];
                                            $statusColor = $statusColors[strtolower($row->status)] ?? 'primary';
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">#{{ $row->booking_no ?? $row->id }}</td>

                                            <td>
                                                <span class="badge bg-light-{{ $statusColor }} border border-{{ $statusColor }}">
                                                    {{ ucfirst($row->status) }}
                                                </span>
                                            </td>

                                            <td>{{ $row->guest_name }}</td>

                                            <td class="text-muted">{{ $row->room_number }}</td>

                                            <td class="text-muted">{{ \Carbon\Carbon::parse($row->check_in_date)->format('d-M-Y') }}</td>

                                            <td class="text-end fw-semibold">
                                                PKR {{ number_format($row->total_amount) }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="ti ti-calendar-off fs-4 d-block mb-2"></i>
                                                No Bookings Found
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======= Payment History ======= -->
                <div class="col-md-12 col-xl-4 mt-4">
                    <div class="section-title mb-3">
                        Payment History
                        <small>Recent payments received</small>
                    </div>
                    <div class="card tx-card">
                        <div class="list-group list-group-flush">

                            @forelse ($payments ?? [] as $row)
                            @php
                                $methodColors = [
                                    'cash'   => ['bg-light-success', 'text-success'],
                                    'card'   => ['bg-light-primary', 'text-primary'],
                                    'bank'   => ['bg-light-info', 'text-info'],
                                    'online' => ['bg-light-warning', 'text-warning'],
                                ];
                                $mColor = $methodColors[strtolower($row->payment_method)] ?? ['bg-light-secondary', 'text-secondary'];
                            @endphp
                            <a href="#" class="list-group-item list-group-item-action tx-item">
                                <div class="d-flex">

                                    <!-- LEFT ICON -->
                                    <div class="flex-shrink-0">
                                        <div class="tx-avatar {{ $mColor[0] }} {{ $mColor[1] }}">
                                            <i class="ti ti-cash f-18"></i>
                                        </div>
                                    </div>

                                    <!-- MID TEXT -->
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Booking #{{ $row->booking_no ?? $row->booking_id }}</h6>
                                        <p class="mb-0 text-muted small">
                                            {{ \Carbon\Carbon::parse($row->created_at)->format('d-M-Y') }}
                                        </p>
                                    </div>

                                    <!-- RIGHT AMOUNT -->
                                    <div class="flex-shrink-0 text-end">
                                        <h6 class="mb-0 text-success">
                                            PKR {{ number_format($row->amount) }}
                                        </h6>

                                        <p class="mb-0 text-muted mt-1 small">
                                            <strong>Method:</strong> {{ $row->payment_method }}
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
                            <div class="text-center p-4 text-muted">
                                <i class="ti ti-receipt-off fs-4 d-block mb-2"></i>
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