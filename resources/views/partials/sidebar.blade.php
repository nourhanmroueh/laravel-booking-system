<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">Booking System</span>
    </a>

    <div class="sidebar">
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column">

                {{-- ADMIN --}}
                @if(auth()->user()->roles->contains('name', 'admin'))

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('services.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-concierge-bell"></i>
                            <p>Services</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('staff.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Staff</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('time-slots.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-clock"></i>
                            <p>Time Slots</p>
                        </a>
                    </li>
                    <li class="nav-item">
                    <a href="{{ route('availability.calendar') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Availability</p>
                    </a>
                </li>

                    <li class="nav-item">
                        <a href="{{ route('bookings.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>Bookings</p>
                        </a>
                    </li>

                @endif

                {{-- STAFF --}}
                @if(auth()->user()->roles->contains('name', 'staff'))

                    <li class="nav-item">
                        <a href="{{ route('bookings.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>My Bookings</p>
                        </a>
                    </li>

                @endif

                {{-- VIEWER --}}
                @if(auth()->user()->roles->contains('name', 'viewer'))

                    <li class="nav-item">
                        <a href="{{ route('bookings.create') }}" class="nav-link">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>New Booking</p>
                        </a>
                    </li>

                @endif

            </ul>
        </nav>
    </div>
</aside>
