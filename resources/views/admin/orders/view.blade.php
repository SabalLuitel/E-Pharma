@extends('backend.layouts.main');

@section('main-container')

    <body>

        <section>
            <div class="content-wrapper">
                <div class="container  w-100 mx-auto shadow p-5">
                    <h1 class="text-center mb-3 bg-dark p-2">Add Orders</h1>
                    <div class="card">
                        <div class="card-body">
                            <a class="btn btn-primary btn-md mb-3" href="{{ route('orders.index') }}" role="button">
                                <i class="fas fa-arrow-circle-left"></i>
                            </a>
                            <form class="forms-sample" action="{{ route('orders.update', $order->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <label for="exampleInputName1" class="form-label">Name</label>
                                            <input type="text" class="form-control" disabled id="exampleInputName1"
                                                aria-describedby="nameHelp" name="name" readonly
                                                value="{{ $order->user->name }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <label for="exampleInputSubject1" class="form-label">Medicine Name</label>
                                            <input type="text" class="form-control" disabled id="exampleInputSubject1"
                                                aria-describedby="subjectHelp" name="medicine Name" readonly
                                                value="{{ $order->medicine->name }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Quantity</label>
                                            <input type="text" class="form-control" disabled id="exampleInputEmail1"
                                                aria-describedby="emailHelp" name="quantity" readonly
                                                value="{{ $order->quantity }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <label for="exampleFormControlTextarea1" class="form-label">medicine
                                                Description</label>
                                            <textarea class="form-control" disabled id="exampleFormControlTextarea1" rows="3" name='medicine description'
                                                readonly>{{ $order->medicine->description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Medicine Status :</label>
                                            <select class="form-select " id="select1" name="medicine_status"
                                              disabled  value="{{ $order->medicine_status }}">
                                                <option value="Ordered">Ordered</option>
                                                <option value="Packaging">Packaging</option>
                                                <option value="Delivering">Delivering</option>
                                                <option value="Delivered">Delivered</option>
                                            </select>
                                            @error('medicine_status ')
                                                <small>{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" name="submit">Edit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script>
            function firstFunction() {
                var x = document.querySelector('input[name=img]:checked').value;
                document.getElementById('imagebox').value = x;
            }
        </script>
    @endsection
