@extends('frontend.layouts.main')
@section('main-container')
    <style>
        .payment-result { padding: 100px 0 60px; background: #f8f9fa; min-height: 70vh; }
        .fail-card { border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 25px rgba(0,0,0,0.1); }
        .fail-header { background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%); padding: 40px; text-align: center; color: #fff; }
        .fail-header i { font-size: 3rem; margin-bottom: 12px; }
        .fail-header h2 { font-weight: 700; color: #fff; }
        .fail-header p { opacity: 0.9; color: #fff; }
        .payment-table thead th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; }
    </style>
    <section class="payment-result">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card fail-card">
                        <div class="fail-header">
                            <i class="fa-solid fa-circle-xmark d-block"></i>
                            <h2>Payment Failed</h2>
                            <p class="mb-0">We're sorry, something went wrong with your payment</p>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Your Items</h5>
                            <div class="table-responsive">
                                <table class="table payment-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Medicine</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($datas as $data)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="fw-bold">{{ $data->medicine->name }}</td>
                                                <td>{{ $data->quantity }}</td>
                                                <td>Rs {{ $data->medicine->unitprice }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-4">
                                <a href="/cart" class="btn btn-danger rounded-pill px-4">
                                    <i class="fa fa-redo me-1"></i> Try Again
                                </a>
                                <a href="/" class="btn btn-outline-secondary rounded-pill px-4 ms-2">
                                    <i class="fa fa-home me-1"></i> Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
