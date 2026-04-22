@extends('backend.layouts.main');
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">View Appointment</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3"
                                href="@if (Auth::user()->role === 'admin') {{ route('admin.appointment.index') }}
                                @elseif(Auth::user()->role === 'doctor') {{ route('doctor.appointment.index') }} @endif"
                                role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <h2 style="text-align: center;"><strong>DigiPharma</strong></h2>
                            <p style="text-align: center;"><strong>Chauthe, Pokhara</strong></p>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        <p class="fw-bold">{{ $appointments->name }}</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <p>{{ $appointments->email }}</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone_no">Phone Number:</label>
                                        <p>{{ $appointments->phone_no }}</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone_no">Status:</label>
                                        @if ($appointments->status == 'pending')
                                            <span class="badge rounded-pill bg-warning">Pending</span>
                                        @elseif($appointments->status == 'approved')
                                            <span class="badge rounded-pill bg-success">Approved</span>
                                        @elseif($appointments->status == 'rejected')
                                            <span class="badge rounded-pill bg-danger">Rejected</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="age">Age:</label>
                                        <p>{{ $appointments->age }}</p>
                                    </div>

                                    <div class="form-group">
                                        <label for="gender">Gender:</label>
                                        <p>{{ $appointments->gender }}</p>
                                    </div>

                                    <!-- Scheduled Date -->
                                    <div class="form-group">
                                        <label for="scheduled_date">Scheduled Date:</label>
                                        <p>{{ $appointments->scheduled_date }}</p>
                                    </div>

                                    <div class="form-group">
                                        <label for="department_id">Department:</label>
                                        <p>{{ $appointments->department->depart_name }}</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="doctor_id">Doctor:</label>
                                        <p>{{ $appointments->doctor->name }}</p>
                                    </div>
                                </div>
                                @if (Auth::user()->role === 'admin')
                                    <div class="text-start">
                                        @if ($appointments->status == 'pending')
                                            <h6 class="text-dark bg-warning p-1 fw-bolder">Please verify or reject the
                                                appointment!</h6>
                                            <a href={{ route('appointment.approve', $appointments->id) }}
                                                class="btn btn-success">Approve Appointment</a>
                                            <a href={{ route('appointment.reject', $appointments->id) }}
                                                class="btn btn-danger">Reject Appointment</a>
                                        @elseif ($appointments->status == 'approved')
                                            <h6 class="text-light bg-success p-1 fw-bolder">The appointment has been
                                                verified!
                                            </h6>
                                        @elseif ($appointments->status == 'rejected')
                                            <h6 class="text-light bg-danger p-1 fw-bolder">The appointment has been
                                                rejected!
                                            </h6>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
    @endsection
