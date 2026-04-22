@extends('backend.layouts.main');
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">View Patient</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('patient.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('patient.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="appointment_id">Appointment:</label>
                                            <select name="appointment_id" id="appointments_id" class="form-control"disabled>
                                                <option value="">Select a appointment</option>
                                                @foreach ($appointments as $appointment)
                                                    <option value="{{ $appointment->id }}"
                                                        {{$appointment->id==$patients->appointment_id? 'selected':''}}>
                                                        {{ $appointment->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('appointment_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="doctor_id">Doctor:</label>
                                            <select name="doctor_id" id="doctors_id" class="form-control"disabled>
                                                <option value="">Select a doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}"
                                                         {{ $doctor->id == $patients->doctor_id ? 'selected' : '' }}>
                                                       
                                                        {{ $doctor->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('doctor_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="prescription_id">Prescription:</label>
                                            <select name="prescription_id" id="prescriptions_id" class="form-control"disabled>
                                                <option value="">Select a prescription</option>
                                                @foreach ($prescriptions as $prescription)
                                                    <option value="{{ $prescription->id }}"
                                                        {{$prescription->id==$patients->prescription_id? 'selected':''}}>
                                                        {{ $prescription->medications }}</option>
                                                @endforeach
                                            </select>
                                            @error('prescription_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="testreport_id">Testreport:</label>
                                            <select name="testreport_id" id="testreports_id" class="form-control" disabled>
                                                <option value="">Select a testreport</option>
                                                @foreach ($testreports as $testreport)
                                                    <option value="{{ $testreport->id }}"
                                                        {{$testreport->id==$patients->testreport_id? 'selected':''}}>
                                                        {{ $testreport->test }}</option>
                                                @endforeach
                                            </select>
                                            @error('testreport_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>

                                        

                                        
                                    </div>        
                                </div>

                               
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

    