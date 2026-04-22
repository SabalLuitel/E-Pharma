<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard.index') }}" class="brand-link">
        <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">
            @if (auth()->user()->role == 'admin')
                Admin
            @elseif(auth()->user()->role == 'doctor')
                Doctor
            @elseif(auth()->user()->role == 'labtechnician')
                Labtechnician
            @elseif(auth()->user()->role == 'medic')
                medic
            @endif
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <ul class="nav">
                    <li class="nav-item">

                    </li>
                    @if (auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                        <a href="{{ route('fileManager.index') }}" class="nav-link">
                            <i class="fa fa-folder" aria-hidden="true"></i>
                            <p>
                                File
                            </p>
                        </a>
                        <li class="nav-item">
                            <a href="{{ route('admin.appointment.index') }}" class="nav-link">
                                <i class="fas fa-calendar-check"></i>
                                <p>
                                    Appointment
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('department.index') }}" class="nav-link">
                                <i class="fas fa-tv"></i>
                                <p>
                                    Department
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('doctor.index') }}" class="nav-link">
                                <i class="fas fa-user-md"></i>
                                <p>
                                    Doctor
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('about.index') }}" class="nav-link">
                                <i class="fas fa-address-card"></i>
                                <p>
                                    About
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('labtechnician.index') }}" class="nav-link">
                                <i class="fas fa-hospital-user"></i>
                                <p>
                                    Labtechnician
                                </p>
                            </a>
                        </li>
                    @elseif(auth()->user()->role == 'doctor')
                        <li class="nav-item">
                            <a href={{ route('doctor.dashboard') }} class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('doctor.appointment.index') }}" class="nav-link">
                                <i class="fas fa-calendar-check"></i>
                                <p>
                                    Appointments
                                </p>
                            </a>

                        </li>

                        <li class="nav-item">
                            <a href="{{ route('prescription.index') }}" class="nav-link">
                                <i class="fas fa-prescription-bottle-alt"></i>
                                <p>
                                    Prescription
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('testreportdoc.index') }}" class="nav-link">
                                <i class="fa fa-clipboard" aria-hidden="true"></i>
                                <p>
                                    Test Report
                                </p>
                            </a>
                        </li>
                    @elseif(auth()->user()->role == 'labtechnician')
                        <li class="nav-item">
                            <a href={{ route('labtechnician.dashboard') }} class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('testreport.index') }}" class="nav-link">
                                <i class="fas fa-calendar-check"></i>
                                <p>
                                    TestReport
                                </p>
                            </a>

                        </li>
                    @elseif(auth()->user()->role == 'medic')
                        <li class="nav-item">
                            <a href={{ route('medic.dashboard') }} class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <a href="{{ route('fileManager.index') }}" class="nav-link">
                            <i class="fa fa-folder" aria-hidden="true"></i>
                            <p>
                                File
                            </p>
                        </a>
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}" class="nav-link">
                                <i class="fa fa-dropbox" aria-hidden="true"></i>
                                <p>
                                    Orders
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('medicine.index') }}" class="nav-link">
                                <i class="fa-solid fa-pills"></i>
                                <p>
                                    Medicine
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('stock.low.index') }}" class="nav-link">
                                <i class="fa-solid fa-tablets"></i>
                                <p>
                                    Low Stock
                                </p>
                            </a>
                        </li>
                    @endif
                </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
