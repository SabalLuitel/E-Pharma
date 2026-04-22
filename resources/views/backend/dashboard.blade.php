@extends('backend.layouts.main')

@section('main-container')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    {{-- <div class="col-sm-6">
                        <h1 class="m-0">
                            @if (auth()->user()->role == 'admin')
                                Admin
                            @elseif(auth()->user()->role == 'doctor')
                                Doctor
                                @endif
                            Dashboard
                        </h1>
                        <hr style="border-top: 2px solid black; margin-top: 0.5rem;">
                    </div><!-- /.col --> --}}
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            @if (auth()->user()->role == 'admin')
                                Admin Dashboard
                        </h1>
                        <hr style="border-top: 2px solid black; margin-top: 0.5rem;">
                    </div><!-- /.col -->
                </div>
                <div class="small-box bg-danger w-50 mx-auto">
                    <div class="inner">
                        <h3>
                            @if (Auth::user()->role == 'admin')
                                {{ $pendigAppointment }}
                            @endif
                        </h3>
                        <p>Pending Appointment</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <a href="/admin/appointment" class="small-box-footer">More info <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
                <hr>
                <!-- Small boxes (Stat box) -->
                <div class="row">

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'admin')
                                        {{ $adminCount }}
                                    @endif
                                </h3>
                                <p>Admins</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'admin')
                                        {{ $userCount }}
                                    @endif
                                </h3>
                                <p>Users</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'admin')
                                        {{ $departmentCount }}
                                    @endif
                                </h3>
                                <p>Departments</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tv"></i>
                            </div>
                            <a href="/admin/department" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->

                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'admin')
                                        {{ $doctorCount }}
                                    @endif
                                </h3>
                                <p>Doctors</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <a href="/admin/doctor" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->

                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'admin')
                                        {{ $labtechnicianCount }}
                                    @endif
                                </h3>
                                <p>LabTechnician</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <a href="/admin/labtechnician" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- /.row (main row) -->

                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                        @elseif(auth()->user()->role == 'doctor')
                            Doctor Dashboard
                        </h1>
                        <hr style="border-top: 2px solid black; margin-top: 0.5rem;">
                    </div><!-- /.col -->
                </div>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'doctor')
                                        {{ $upcomingAppointmentsCount }}
                                    @endif
                                </h3>
                                <p>Upcoming Appointments</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>


                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'doctor')
                                        {{ $completedAppointmentsCount }}
                                    @endif
                                </h3>
                                <p>Completed Appointments</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                        @elseif(auth()->user()->role == 'labtechnician')
                            LabTechnician Dashboard
                        </h1>
                        <hr style="border-top: 2px solid black; margin-top: 0.5rem;">
                    </div><!-- /.col -->
                </div>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>
                                    @if (Auth::user()->role == 'labtechnician')
                                        {{ $testreportCount }}
                                    @endif
                                </h3>
                                <p>Testreport</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->

                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                        @elseif(auth()->user()->role == 'medic')
                            Medic Dashboard
                        </h1>
                        <hr style="border-top: 2px solid black; margin-top: 0.5rem;">
                    </div><!-- /.col -->
                </div>
                {{-- <h2 class="btn btn-danger" style="cursor:default">Low on stock</h2> --}}
                <div class="row">
                    @if (Auth::user()->role == 'medic')
                        @foreach ($medicine as $meds)
                            <div class="col-lg-3 col-6">
                                <!-- small box -->
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <div class="d-flex" style="align-items: center">

                                            <h3>
                                                {{ $meds->quantity }}
                                            </h3>
                                            <h5><strong>-Piece</strong></h5>
                                            <p>Low on stock</p>
                                        </div>
                                        <p>{{ $meds->name }}</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-pills"></i>

                                    </div>
                                    <a href="{{ route('stock.low.index') }}" class="small-box-footer">More info <i
                                            class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>
                                        @if (Auth::user()->role == 'medic')
                                            {{ $undeliveredOrder }}
                                        @endif
                                    </h3>
                                    <p>Not Delivered</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-tv"></i>
                                </div>
                                <a href="/medic/orders" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>
                                        @if (Auth::user()->role == 'medic')
                                            {{ $newOrder }}
                                        @endif
                                    </h3>
                                    <p>New Order</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-tv"></i>
                                </div>
                                <a href="/medic/orders" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    @endif
                </div>
                @endif

        </section>
    </div>
    <!-- /.content -->
    <!-- /.content-wrapper -->
@endsection
