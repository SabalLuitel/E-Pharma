@extends('frontend.layouts.main')

@section('main-container')
    <style>
        .profile-section { padding: 100px 0 60px; background: #f8f9fa; min-height: 80vh; }
        .profile-header { background: linear-gradient(135deg, #1977cc 0%, #0d47a1 100%); border-radius: 16px; padding: 30px; color: #fff; margin-bottom: 30px; }
        .profile-header h2 { font-weight: 700; color: #fff; }
        .profile-header h4, .profile-header p { color: rgba(255,255,255,0.85); }
        .profile-card { border: none; border-radius: 14px; box-shadow: 0 2px 15px rgba(0,0,0,0.06); overflow: hidden; }
        .profile-card .card-header { background: #fff; border-bottom: 2px solid #f0f0f0; padding: 16px 20px; }
        .profile-card .card-header h4 { font-weight: 700; color: #2c3e50; margin: 0; }
        .table-modern { border-collapse: separate; border-spacing: 0; }
        .table-modern thead th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; border: none; padding: 12px 16px; }
        .table-modern tbody td { padding: 12px 16px; vertical-align: middle; border-bottom: 1px solid #f0f0f0; }
        .table-modern tbody tr:hover { background: #f8fbff; }
        .badge { font-weight: 500; padding: 5px 12px; border-radius: 20px; font-size: 0.78rem; }
        .btn-action { border-radius: 8px; font-size: 0.8rem; font-weight: 500; }
    </style>

    <section class="profile-section">
        <div class="container">
            <div class="profile-header text-center">
                <h2><i class="fa-solid fa-circle-user me-2"></i>{{ $user->name }}</h2>
                <p class="mb-0"><i class="fa-solid fa-envelope me-1"></i> {{ $user->email }}</p>
                <p class="mt-2 mb-0" style="font-size:0.9rem; opacity:0.8;">DigiPharma &bull; Chauthe, Pokhara &bull; Get Well Soon!</p>
            </div>

            {{-- Appointments --}}
            <div class="card profile-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fa-solid fa-calendar-check me-2 text-primary"></i>My Appointments</h4>
                    <a href="{{ url('/appointment') }}" class="btn btn-sm btn-primary rounded-pill px-3">
                        <i class="fa fa-plus me-1"></i> New Appointment
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Department</th>
                                    <th>Doctor</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user->appointment as $appointment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($appointment->scheduled_date)->format('M d, Y h:i A') }}</td>
                                        <td>{{ $appointment->department->depart_name }}</td>
                                        <td>{{ $appointment->doctor->name }}</td>
                                        <td>
                                            @if ($appointment->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif ($appointment->status === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($appointment->status === 'pending')
                                                <button type="button" class="btn btn-danger btn-sm btn-action" data-bs-toggle="modal"
                                                    data-bs-target="#cancel-modalId-{{ $appointment->id }}">
                                                    <i class="fa-solid fa-xmark me-1"></i> Cancel
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-primary btn-sm btn-action" data-bs-toggle="modal"
                                                    data-bs-target="#modalId-{{ $appointment->id }}">
                                                    <i class="fa-solid fa-eye me-1"></i> View
                                                </button>
                                                <a href="{{ route('download', $appointment->id) }}" class="btn btn-sm btn-outline-success btn-action">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- View Details Modal --}}
                                    <div class="modal fade" id="modalId-{{ $appointment->id }}" tabindex="-1" data-bs-backdrop="static"
                                        data-bs-keyboard="false" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md">
                                            <div class="modal-content" style="border-radius: 16px;">
                                                <div class="modal-header" style="background: linear-gradient(135deg, #1977cc, #0d47a1); color:#fff; border-radius: 16px 16px 0 0;">
                                                    <h5 class="modal-title" style="color:#fff;">
                                                        <i class="fa-solid fa-file-medical me-2"></i>Appointment Details
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <h6 class="text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Patient Info</h6>
                                                        <p class="mb-1"><strong>Name:</strong> {{ $appointment->name }}</p>
                                                        <p class="mb-1"><strong>Age:</strong> {{ $appointment->age }} | <strong>Gender:</strong> {{ $appointment->gender }}</p>
                                                    </div>
                                                    <hr>
                                                    <div class="mb-3">
                                                        <h6 class="text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Test Report</h6>
                                                        @if ($appointment->testreport)
                                                            <p class="mb-1"><strong>Test:</strong> {{ $appointment->testreport->test }}</p>
                                                            <p class="mb-1"><strong>Result:</strong> {{ $appointment->testreport->result }}</p>
                                                            <p class="mb-0"><strong>Ref Range:</strong> {{ $appointment->testreport->ref_range }}</p>
                                                        @else
                                                            <p class="text-muted mb-0">No test report available</p>
                                                        @endif
                                                    </div>
                                                    <hr>
                                                    <div>
                                                        <h6 class="text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Prescription</h6>
                                                        @if ($appointment->prescription)
                                                            <p class="mb-1"><strong>Diagnosis:</strong> <em>{{ $appointment->prescription->diagnosis }}</em></p>
                                                            <p class="mb-1"><strong>Medications:</strong> {{ $appointment->prescription->medications }}</p>
                                                            <p class="mb-0"><strong>Instructions:</strong> {{ $appointment->prescription->instructions }}</p>
                                                        @else
                                                            <p class="text-muted mb-0">No prescription available</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Cancel Modal --}}
                                    <div class="modal fade" id="cancel-modalId-{{ $appointment->id }}" tabindex="-1"
                                        data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content" style="border-radius: 14px;">
                                                <div class="modal-header border-0 pb-0">
                                                    <h6 class="modal-title fw-bold">Cancel Appointment?</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body pt-2">
                                                    <p class="text-muted mb-0">Are you sure you want to cancel this appointment?</p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">No</button>
                                                    <a href="{{ route('appointment.cancel', $appointment->id) }}" class="btn btn-sm btn-danger">Yes, Cancel</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Orders --}}
            @if (count($orders))
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4><i class="fa-solid fa-pills me-2 text-success"></i>Ordered Medicine</h4>
                        <a href="{{ url('/shop') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="fa fa-shopping-bag me-1"></i> Shop More
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Medicine</th>
                                        <th>Image</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-bold">{{ $order->medicine->name }}</td>
                                            <td>
                                                <a target="_blank" href="{{ url('uploads/' . $order->medicine->img) }}">
                                                    <img src="{{ asset('uploads/' . $order->medicine->img) }}"
                                                        width="45px" height="45px" alt="medicine"
                                                        style="border-radius: 8px; object-fit: cover;">
                                                </a>
                                            </td>
                                            <td>{{ $order->quantity }}</td>
                                            <td>Rs {{ $order->medicine->unitprice }}</td>
                                            <td><span class="badge bg-success">{{ $order->medicine_status }}</span></td>
                                            <td>
                                                <button type="button" class="btn btn-outline-primary btn-sm btn-action" data-bs-toggle="modal"
                                                    data-bs-target="#ordermodalId-{{ $order->id }}">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="ordermodalId-{{ $order->id }}" tabindex="-1"
                                            data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md">
                                                <div class="modal-content" style="border-radius: 16px;">
                                                    <div class="modal-header" style="background: linear-gradient(135deg, #28a745, #1e7e34); color:#fff; border-radius: 16px 16px 0 0;">
                                                        <h5 class="modal-title" style="color:#fff;">
                                                            <i class="fa-solid fa-receipt me-2"></i>Order Details
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <p class="mb-2"><strong>Ordered By:</strong> {{ $order->user->name }}</p>
                                                        <hr>
                                                        @if ($order->medicine)
                                                            <h6 class="text-muted text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Medication</h6>
                                                            <p class="mb-1"><strong>Name:</strong> {{ $order->medicine->name }}</p>
                                                            <p class="mb-1"><strong>Price:</strong> Rs {{ $order->medicine->unitprice }}</p>
                                                            <p class="mb-1"><strong>Dose:</strong> {{ $order->medicine->dose }} Mg</p>
                                                            <p class="mb-0"><strong>Description:</strong> {{ $order->medicine->description }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
