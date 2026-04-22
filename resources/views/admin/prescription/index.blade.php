@extends('backend.layouts.main')
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container w-100 mx-auto shadow p-5">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <h1 class="text-center mb-3 bg-dark p-2">Manage Prescription</h1>
                        <div class="card">
                            <div class="card-body">
                                {{-- <a class="btn btn-success btn-md mb-3 " href="{{ route('prescription.create') }}"
                                    role="button" class="p-3"> <i class="fa-solid fa-plus"></i></a> --}}
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th> S.N. </th>
                                                <th> Appointment </th>
                                                <th> Doctor</th>
                                                <th> Diagnosis </th>
                                                <th> Medications </th>
                                                <th> Instructions</th>

                                                <th> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($appointments as $appointment)
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>{{ $appointment->name }}</td>
                                                    <td>{{ $appointment->doctor->name }}</td>
                                                    <td>
                                                        @if ($appointment->prescription)
                                                            {{ $appointment->prescription->diagnosis }}
                                                        @else
                                                            <span class="text-danger">Not Added</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($appointment->prescription)
                                                            {{ $appointment->prescription->medications }}
                                                        @else
                                                            <span class="text-danger">Not Added</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($appointment->prescription)
                                                            {{ $appointment->prescription->instructions }}
                                                        @else
                                                            <span class="text-danger">Not Added</span>
                                                        @endif
                                                    </td>
                                                    <!-- Rest of your table cell content -->
                                                    <td>
                                                        <a class="btn btn-primary btn-sm "
                                                            href={{ route('prescription.manage',  ['id' => $appointment->id]) }}
                                                            role="button"><i
                                                                class="fa-sharp fa-solid fa-pen-to-square"></i>
                                                        </a>
                                                        @if ($appointment->prescription)
                                                            <a class="btn btn-info btn-sm "
                                                                href="{{ route('prescription.show', $appointment->prescription->id) }}"
                                                                role="button"><i class="fa-solid fa-eye"></i>
                                                            </a>
                                                            <!-- Modal trigger button -->
                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modalId-{{ $appointment->id }}">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        @endif

                                                        <!-- Modal Body -->
                                                        <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                                        <div class="modal fade" id="modalId-{{  $appointment->id }}"
                                                            tabindex="-1" data-bs-backdrop="static"
                                                            data-bs-keyboard="false" role="dialog"
                                                            aria-labelledby="modalTitleId" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="modalTitleId">Delete
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Are you sure want to delete?
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <form
                                                                            action="{{ route('prescription.destroy',  $appointment->id) }}"
                                                                            method="POST" enctype="multipart/form-data">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button"
                                                                                class="btn btn-secondary btn-sm"
                                                                                data-bs-dismiss="modal">NO</button>
                                                                            <button type="submit" name="submit"
                                                                                class="btn btn-danger btn-sm "><i
                                                                                    class="fa-solid fa-trash"></i></button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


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
