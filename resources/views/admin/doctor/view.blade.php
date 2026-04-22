@extends('backend.layouts.main');
@section('main-container')

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">View Doctor</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('doctor.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('doctor.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Name:</label>
                                            <input type="text" name="name" id="name" value="{{ $doctors->name }}"
                                                class="form-control" readonly>
                                            @error('name')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="specialization">Specialization:</label>
                                            <input type="text" name="specialization"
                                                id="specialization"value="{{ $doctors->specialization }}"
                                                class="form-control" readonly>
                                            @error('specialization')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="department_id">Department:</label>
                                            <select name="department_id" id="department_id" class="form-control" disabled>
                                                <option value="">Select a department</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}"
                                                        {{ $department->id == $doctors->department_id ? 'selected' : '' }}>
                                                        {{ $department->depart_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('department_id')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                        <div class="col-md-12">
                                            <div class="mb-3 form-group">
                                                <!-- Modal trigger button -->
                                                <!-- Modal Body -->
                                                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                                <div class="modal fade" id="modalId" tabindex="-1"
                                                    data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
                                                    aria-labelledby="modalTitleId" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md"
                                                        role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalTitleId">Choose
                                                                    photo
                                                                </h5>
                                                                <button type="button" class="btn-close btn-primary"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fas fa-arrow-circle-left"></i>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">


                                                                <style>
                                                                    [type=radio]:checked+img {
                                                                        outline: 2px solid #f00;
                                                                    }
                                                                </style>

                                                                @foreach ($files as $file)
                                                                    <label>
                                                                        <input type="radio" name="img"
                                                                            value="{{ $file->img }}"
                                                                            style="opacity: 0;" />
                                                                        <img src="{{ asset('uploads/' . $file->img) }}"
                                                                            alt="" height="100px;" width="100px;"
                                                                            style="margin-right:20px; margin-bottom:10px;">
                                                                    </label>
                                                                @endforeach
                                                                <div>
                                                                    {{ $files->links() }}
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="button" class="btn btn-primary"
                                                                    data-bs-dismiss="modal"
                                                                    onclick=" firstFunction()">Save</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="form-group col-12 mb-0">
                                                <label class="col-form-label">Image</label>
                                            </div>
                                            <div class="form-group col-12 mb-2">
                                                <a target="_blank" href="{{ url('uploads/' . $doctors->img) }}"><img
                                                        src="{{ asset('uploads/' . $doctors->img) }}" width="100px"
                                                        height="100px" alt="no"></a>
                                            </div>

                                            <div class="input-group mb-3 col">
                                                <input id="imagebox" type="text" class="form-control" disabled
                                                    name="img" readonly value="{{ $doctors->img }}">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-primary btn-md"
                                                        data-bs-toggle="modal" data-bs-target="#modalId">
                                                        Choose Image
                                                    </button>
                                                </div>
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
