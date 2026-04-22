@extends('backend.layouts.main');
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">View Testreport</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('testreportdoc.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>


                            <h2 style="text-align: center;"><strong>DigiPharma</strong></h2>
                            <p style="text-align: center;"><strong>Chauthe, Pokhara</strong></p>




                            <div class="row">
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <span class="fw-bold">Name:</span>
                                        <b>{{ $appointments->name }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Age:</span>
                                        <b>{{ $appointments->age }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Gender:</span>
                                        <b>{{ $appointments->gender }}</b>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <span class="fw-bold">Phone:</span>
                                        <b>{{ $appointments->phone_no }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Email:</span>
                                        <b>{{ $appointments->email }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Department:</span>
                                        <b>{{ $appointments->department->depart_name }}</b>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <h3><strong>Test Reports:</strong></h3>
                            {{-- <form class="forms-sample" action="{{ route('testreport.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf --}}
                            <div class="row">
                                <div class="col-md-6">

                                    {{-- <div class="my-3">
                                            <span class="fw-bold">LabTechnologist:</span>
                                            <b>{{ $testreports->labtechnician->name }}</b>
                                        </div> --}}
                                    <div class="my-3">
                                        <span class="fw-bold">Sample Registered Date:</span>
                                        <b>{{ $testreports->test_date }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Test:</span>
                                        <b>{{ $testreports->test }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Result:</span>
                                        <b>{{ $testreports->result }}</b>
                                    </div>
                                    <div class="my-3">
                                        <span class="fw-bold">Ref_Range:</span>
                                        <b>{{ $testreports->ref_range }}</b>
                                    </div>



                                </div>
                            </div>


                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </section>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
    @endsection
