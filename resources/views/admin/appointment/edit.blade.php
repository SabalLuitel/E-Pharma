@extends('backend.layouts.main');

@section('main-container');

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Edit Appointment</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{route('appointment.index')}}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('appointment.update', $appointments->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Name:</label>
                                            <input type="text" name="name" id="name" value="{{$appointments->name}}"class="form-control"
                                                required>
                                            @error('name')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email:</label>
                                            <input type="email" name="email" id="email" value="{{$appointments->email}}"class="form-control"
                                                required>
                                            @error('email')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="phone_no">Phone_no.:</label>
                                            <input type="tel" name="phone_no" id="phone_no"value="{{$appointments->phone_no}}" class="form-control"
                                                required>
                                            @error('phone_no')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="age">Age:</label>
                                        <input type="number" name="age" id="age" value="{{$appointments->age}}"class="form-control" required>
                                        @error('age')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="gender">Gender:</label>
                                        <select name="gender" id="gender"value="{{$appointments->gender}}" class="form-control" required>
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                        @error('gender')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    
                                    
<!-- Scheduled Date -->
<div class="form-group">
    <label for="scheduled_date">Scheduled Date:</label>
    <input type="date" name="scheduled_date" id="scheduled_date" value="{{$appointments->scheduled_date}}"class="form-control" required>
    @error('scheduled_date')
        <small class="text-danger"> {{ $message }}</small>
    @enderror
</div>


                                    <div class="form-group">
                                        <label for="department_id">Department:</label>
                                        <select name="department_id" id="departments_id" class="form-control">
                                            <option value="">Select a department</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}"
                                                    {{ $department->id == $appointments->department_id ? 'selected' : '' }}>>
                                                    {{ $department->depart_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('department_id')
                                            <small class="text-danger"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="doctor_id">Doctor:</label>
                                        <select name="doctor_id" id="doctors_id" class="form-control">
                                            <option value="">Select a doctor</option>
                                            @foreach ($doctors as $doctor)
                                                <option value="{{ $doctor->id }}"
                                                     {{ $doctor->id == $appointments->doctor_id ? 'selected' : '' }}>
                                                    {{ $doctor->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('doctor_id')
                                            <small class="text-danger"> {{ $message }}</small>
                                        @enderror
                                    </div>

                                    
                                </div>
                                <button type="submit" class="btn btn-primary">Update Appointment</button>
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
