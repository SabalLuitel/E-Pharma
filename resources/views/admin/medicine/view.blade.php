@extends('backend.layouts.main');

@section('main-container')

    <body>

        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Add Medicine</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('medicine.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('medicine.update', $medicine->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputText1" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="exampleInputText1"
                                                aria-describedby="textHelp" disabled name="name"
                                                value="{{ $medicine->name }}">
                                            @error('name')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputText1" class="form-label">Dose</label>
                                            <input type="number" class="form-control" id="exampleInputText1"
                                                aria-describedby="textHelp" disabled name="dose" max="100000"
                                                value="{{ $medicine->dose }}">
                                            @error('dose')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputText1" class="form-label">quantity</label>
                                            <input type="number" class="form-control" id="exampleInputText1"
                                                aria-describedby="textHelp" disabled name="quantity" max="10000"
                                                value="{{ $medicine->quantity }}">
                                            @error('quantity')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputText1" class="form-label">Unit Price</label>
                                            <input type="number" class="form-control" id="exampleInputText1"
                                                aria-describedby="textHelp" disabled name="unitprice"
                                                value="{{ $medicine->unitprice }}">
                                            @error('unitprice')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name='description' disabled>{{ $medicine->description }}</textarea>
                                            @error('description')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <!-- Modal trigger button -->
                                            <!-- Modal Body -->
                                            <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                            <div class="modal fade" id="modalId" tabindex="-1" data-bs-backdrop="static"
                                                data-bs-keyboard="false" role="dialog" aria-labelledby="modalTitleId"
                                                aria-hidden="true">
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
                                                                        value="{{ $file->img }}" style="opacity: 0;" />
                                                                    <img src="{{ asset('uploads/' . $file->img) }}"
                                                                        alt="" height="100px;" width="100px;"
                                                                        style="margin-right:20px; margin-bottom:10px;">
                                                                </label>
                                                            @endforeach
                                                            <div>
                                                                {{ $files->links() }}
                                                            </div>
                                                            <?php
                                                            ?>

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
                                        <a target="_blank" href="{{ url('uploads/' . $medicine->img) }}"><img
                                                src="{{ asset('uploads/' . $medicine->img) }}" width="50px"
                                                height="50px" alt="no"></a>
                                        <div class="input-group mb-3 col">
                                            <input id="imagebox" type="text" class="form-control" disabled
                                                name="img" readonly value="{{ $medicine->img }}">
                                            <div class="input-group-append">

                                            </div>
                                        </div>
                                    </div>
                                    @error('img')
                                        <small>{{ $message }}</small>
                                    @enderror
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

        <!-- Optional: Place to the bottom of scripts -->
    @endsection
