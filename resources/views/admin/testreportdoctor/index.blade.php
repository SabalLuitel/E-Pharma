@extends('backend.layouts.main')
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container w-100 mx-auto shadow p-5">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <h1 class="text-center mb-3 bg-dark p-2">Manage Testreport</h1>
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th> S.N. </th>
                                                <th> Appointment </th>
                                                <th> Doctor</th>
                                                <th> Department</th>
                                                <th> Test_date </th>
                                                <th> Test </th>
                                                <th> Result</th>
                                                <th> Ref_range</th>
                                                <th> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($appointments as $appointment)
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td> {{ $appointment->name }} </td>
                                                    <td> {{ $appointment->doctor->name }} </td>
                                                    <td> {{ $appointment->department->depart_name }} </td>
                                                    @if ($appointment->testreport)
                                                        <td>{{ $appointment->testreport->test_date }}</td>
                                                        <td>{{ $appointment->testreport->test }}</td>
                                                        <td> {{ $appointment->testreport->result }} </td>
                                                        <td> {{ $appointment->testreport->ref_range }} </td>
                                                    @else
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    @endif
                                                    <td>
                                                        @if ($appointment->testreport)
                                                            <a class="btn btn-info btn-sm "
                                                                href="{{ route('testreportdoc.show', $appointment->testreport->id) }}"
                                                                role="button"><i class="fa-solid fa-eye"></i> </a>
                                                            <!-- Modal trigger button -->
                                                        @endif


                                                        <!-- Optional: Place to the bottom of scripts -->
                                                        <script>
                                                            const myModal = new bootstrap.Modal(document.getElementById('modalId'), options)
                                                        </script>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $appointments->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
        <script src="https://kit.fontawesome.com/ecd7f2ff6f.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
    @endsection
