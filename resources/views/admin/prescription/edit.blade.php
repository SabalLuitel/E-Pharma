@extends('backend.layouts.main');

@section('main-container');

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Edit Prescription</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{route('prescription.index')}}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('prescription.update', $prescriptions->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="appointment_id">Appointment:</label>
                                            <select name="appointment_id" id="appointments_id" class="form-control">
                                                <option value="">Select a appointment</option>
                                                @foreach ($appointments as $appointment)
                                                    <option value="{{ $appointment->id }}"
                                                        {{$appointment->id==$prescriptions->appointment_id? 'selected':''}}>
                                                        {{ $appointment->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('appointment_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="doctor_id">Doctor:</label>
                                            <select name="doctor_id" id="doctors_id" class="form-control">
                                                <option value="">Select a doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}"
                                                         {{ $doctor->id == $prescriptions->doctor_id ? 'selected' : '' }}>
                                                       
                                                        {{ $doctor->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('doctor_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="diagnosis">Diagnosis:</label>
                                            <input type="text" name="diagnosis" id="diagnosis"value="{{$prescriptions->diagnosis}}" class="form-control"
                                                required>
                                            @error('diagnosis')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="medications">Medications:</label>
                                            <input type="text" name="medications" id="medications"value="{{$prescriptions->medications}}" class="form-control"
                                                required>
                                            @error('medications')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="instructions">Instruction:</label>
                                            <input type="text" name="instructions" id="instructions" value="{{$prescriptions->instructions}}"class="form-control"
                                                required>
                                            @error('instructions')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>


                                        
                                    </div>        
                                </div>

                                <button type="submit" class="btn btn-primary">Edit Prescription</button>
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

       