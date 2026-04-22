@extends('backend.layouts.main');

@section('main-container')
    <body>
     
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Add Testreport</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('testreport.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            
                            <form class="forms-sample" action="{{ route('testreport.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="col-md-6">

                                      
                                        
                                        
                                        {{-- <div class="form-group">
                                            <label for="labtechnician_id">Labtechnician:</label>
                                            <select name="labtechnician_id" id="labtechnicians_id" class="form-control">
                                                <option value="">Select a labtechnician</option>
                                                @foreach ($labtechnicians as $labtechnician)
                                                    <option value="{{ $labtechnician->id }}">{{ $labtechnician->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('labtechnician_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        --}}
                                        <div class="form-group">
                                            <label for="appointment_id">Appointment:</label>
                                            <select name="appointment_id" id="appointments_id" class="form-control">
                                                <option value="">Select a appointment</option>
                                                @foreach ($appointments as $appointment)
                                                    <option value="{{ $appointment->id }}">{{ $appointment->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('appointment_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                       

                                        {{-- <div class="form-group">
                                            <label for="test_date">Test Date:</label>
                                            <input type="date" name="test_date" id="test_date" class="form-control"  value="{{ now()->toDateString() }}" required>
                                            @error('test_date')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div> --}}

                                        <div class="form-group">
                                            <label for="test_date">Test Date and Time:</label>
                                            <input type="datetime-local" name="test_date" id="test_date" class="form-control"
                                                   value="{{ now()->format('Y-m-d\TH:i') }}" readonly>
                                            @error('test_date')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="test">Test:</label>
                                            <input type="text" name="test" id="test" class="form-control"
                                                required>
                                            @error('test')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        
                                    </div>   

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="result">Result:</label>
                                            <input type="text" name="result" id="result" class="form-control"
                                                required>
                                            @error('result')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ref_range">Ref_range:</label>
                                            <input type="text" name="ref_range" id="ref_range" class="form-control"
                                                required>
                                            @error('ref_range')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        </div>


                                        
                                        
                                </div>

                                <button type="submit" class="btn btn-primary">Create Testreport</button>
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

    