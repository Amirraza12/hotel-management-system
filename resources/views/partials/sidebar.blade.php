<!-- [ Sidebar Menu ] start -->
<style>
  .pc-item .pc-micon i {
    display: inline-block !important;
  }
</style>

<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <!-- Header -->
    <div class="m-header">
      <a href="{{ route('dashboard') }}" class="b-brand text-primary d-flex align-items-center">
        
        @php
          $business_id = session('business_id');
          $name = session('name') ?? '';
          $logo = session('logo') ?? '';
          $logo_path = !empty($logo)
              ? asset('assets/images/logo/'.$logo)
              : asset('assets/images/logo/asaanbiz.png');
        @endphp

        <div style="width:70px; height:70px;">
          <img src="{{ $logo_path }}" class="user-avtar rounded-circle"
               style="width:100%; height:100%; object-fit:cover;">
        </div>
        <h6 class="mb-0">{{ $name }}</h6>
      </a>
    </div>

    <div class="navbar-content">
      <ul class="pc-navbar">

    <!-- Dashboard -->
    <li class="pc-item">
        <a href="{{ route('dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Dashboard</span>
        </a>
    </li>

    <!-- Masters -->
    <li class="pc-item pc-caption">
        <label>Masters</label>
    </li>

    <li class="pc-item">
        <a href="{{route('room-types.index')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-building"></i></span>
            <span class="pc-mtext">Room Types</span>
        </a>
    </li>

    <li class="pc-item">
        <a href="{{route('rooms.index')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-bed"></i></span>
            <span class="pc-mtext">Rooms</span>
        </a>
    </li>

    {{-- <li class="pc-item">
        <a href="#" class="pc-link">
            <span class="pc-micon"><i class="ti ti-star"></i></span>
            <span class="pc-mtext">Amenities</span>
        </a>
    </li> --}}

    <!-- Guest Management -->
    <li class="pc-item pc-caption">
        <label>Guest Management</label>
    </li>

    <li class="pc-item">
        <a href="{{route('customers.index')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Guests</span>
        </a>
    </li>

    <!-- Booking -->
    <li class="pc-item pc-caption">
        <label>Booking</label>
    </li>

    <li class="pc-item">
        <a href="{{route('bookings.index')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-calendar-event"></i></span>
            <span class="pc-mtext">Bookings</span>
        </a>
    </li>

    <li class="pc-item">
        <a href="{{route('bookings.check_in')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-login"></i></span>
            <span class="pc-mtext">Check In</span>
        </a>
    </li>

    <li class="pc-item">
        <a href="{{route('bookings.check_out')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-logout"></i></span>
            <span class="pc-mtext">Check Out</span>
        </a>
    </li>

    <!-- Billing -->
    <li class="pc-item pc-caption">
        <label>Billing</label>
    </li>

    <li class="pc-item">
        <a href="{{route('billings.payment')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
            <span class="pc-mtext">Payments</span>
        </a>
    </li>

    {{-- <li class="pc-item">
        <a href="{{route('billings.invoice')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-file-invoice"></i></span>
            <span class="pc-mtext">Invoices</span>
        </a>
    </li> --}}

    <!-- Reports -->
    <li class="pc-item pc-caption">
        <label>Reports</label>
    </li>

    <li class="pc-item">
        <a href="{{route('reports.booking')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-report"></i></span>
            <span class="pc-mtext">Booking Report</span>
        </a>
    </li>

    <li class="pc-item">
        <a href="{{route('reports.payment')}}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-report-money"></i></span>
            <span class="pc-mtext">Payment Report</span>
        </a>
    </li>
    

</ul>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end -->