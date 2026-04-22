@extends('backend.layouts.main');

@section('main-container');

    <body>
        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Edit LabTechnician</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{route('labtechnician.index')}}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('labtechnician.update', $labtechnicians->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Name:</label>
                                            <input type="text" name="name" id="name" value="{{ $labtechnicians->name }}"class="form-control"
                                                required>
                                            @error('name')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email:</label>
                                            <input type="email" name="email" id="email"value="{{ $labtechnicians->email }}" class="form-control"
                                                required>
                                            @error('email')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="phone-no">Phone_no.:</label>
                                            <input type="tel" name="phone_no" id="phone_no"value="{{ $labtechnicians->phone_no }}" class="form-control"
                                                required>
                                            @error('phone_no')
                                                <small class="text-danger"> {{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <button type="submit" class="btn btn-primary">Update LabTechnician</button>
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
