@extends('backend.layouts.main');

@section('main-container')

    <body>

        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Add Prescription</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('prescription.index') }}" role="button"><i
                                    class="fas fa-arrow-circle-left"></i>
                            </a>
                            <h2><strong>Appointment Details:</strong></h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <span class="fw-bold">Name:</span>
                                        <b>{{ $appointment->name }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Age:</span>
                                        <b>{{ $appointment->age }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Gender:</span>
                                        <b>{{ $appointment->gender }}</b>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <span class="fw-bold">Phone:</span>
                                        <b>{{ $appointment->phone_no }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Email:</span>
                                        <b>{{ $appointment->email }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Department:</span>
                                        <b>{{ $appointment->department->depart_name }}</b>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <h2><strong>Enter Prescription:</strong></h2>
                            <form class="forms-sample" action="{{ route('prescription.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="diagnosis">Diagnosis:</label>
                                            <input type="text" name="diagnosis" id="diagnosis" class="form-control"
                                                value="@if ($prescription !== null) {{ $prescription->diagnosis }} @endif"
                                                required>
                                            @error('diagnosis')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="medications">Medications:</label>
                                            <input type="text" name="medications" id="medications" class="form-control"
                                                value="@if ($prescription !== null) {{ $prescription->medications }} @endif"
                                                required>
                                            @error('medications')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="instructions">Instruction:</label>
                                            <textarea type="text" name="instructions" id="instructions" class="form-control" required>@if ($prescription !== null){{ $prescription->instructions }}@endif</textarea>
                                            @error('instructions')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <input type="hidden" value="{{ $appointment->id }}"
                                            name="appointment_id"id="appointment_id">
                                        <input type="hidden" value="{{ $appointment->doctor_id }}" name="doctor_id">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Create Prescription</button>
                            </form>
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
