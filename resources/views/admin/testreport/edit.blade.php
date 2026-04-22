@extends('backend.layouts.main');

@section('main-container')
    ;

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Manage Test Report</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('testreport.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Appointment of:</h4>
                                    <h5 class="fw-bolder">{{ $appointment->name }}</h5>
                                    <br>
                                    <h4>Doctor:</h4>
                                    <h5 class="fw-bolder"> {{ $appointment->doctor->name }} </h5>
                                </div>
                                <div class="col-md-6">
                                    <h4>Department:</h4>
                                    <h5 class="fw-bolder">{{ $appointment->department->depart_name }}</h5>
                                    <br>
                                    <h4>Appointment Date:</h4>
                                    <h5 class="fw-bolder">{{ $appointment->scheduled_date }}</h5>
                                </div>
                            </div>
                            <hr>
                            <form class="forms-sample" action="{{ route('testreport.update', $appointment->id) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="test_date">Test Date:</label>
                                            <input type="datetime-local" name="test_date"
                                                id="test_date"value="@if ($testreport != null) {{ $testreport->test_date }} @endif"
                                                class="form-control" min="{{ date('Y-m-d') }}"
                                                max="{{ date('Y-m-d', strtotime('+7 days')) }}T23:59">
                                            @error('test_date')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="test">Test:</label>
                                            <input type="text" name="test"
                                                id="test"value="@if ($testreport != null) {{ $testreport->test }} @endif"
                                                class="form-control" required>
                                            @error('test')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="result">Result:</label>
                                            <input type="text" name="result"
                                                id="result"value="@if ($testreport != null) {{ $testreport->result }} @endif"
                                                class="form-control" required>
                                            @error('result')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ref_range">Ref_range:</label>
                                            <input type="text" name="ref_range"
                                                id="ref_range"value="@if ($testreport != null) {{ $testreport->ref_range }} @endif"
                                                class="form-control" required>
                                            @error('ref_range')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
        <script>
            // Get the datetime input field
            var dateField = document.getElementById('test_date');

            // Get the current date
            var currentDate = new Date();

            // Calculate the minimum and maximum dates
            var minDate = new Date(currentDate.getTime()); // Tomorrow
            var maxDate = new Date(currentDate.getTime() + (86400000 * 7)); // Seven days from tomorrow

            // Format dates as strings for the input field
            var minDateString = minDate.toISOString().slice(0, 16);
            var maxDateString = maxDate.toISOString().slice(0, 16);

            // Set the min and max attributes of the datetime input field
            dateField.setAttribute('min', minDateString);
            dateField.setAttribute('max', maxDateString);
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
    @endsection
