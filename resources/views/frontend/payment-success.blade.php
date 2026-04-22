@extends('frontend.layouts.main')
@section('main-container')
    <style>
        .payment-result { padding: 100px 0 60px; background: #f8f9fa; min-height: 70vh; }
        .success-card { border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 25px rgba(0,0,0,0.1); }
        .success-header { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); padding: 40px; text-align: center; color: #fff; }
        .success-header i { font-size: 3rem; margin-bottom: 12px; }
        .success-header h2 { font-weight: 700; color: #fff; }
        .success-header p { opacity: 0.9; color: #fff; }
        .payment-table thead th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; }
        .total-bar { background: #f0faf0; padding: 16px 24px; border-radius: 12px; }
    </style>
    <section class="payment-result">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card success-card">
                        <div class="success-header">
                            <i class="fa-solid fa-circle-check d-block"></i>
                            <h2>Payment Successful!</h2>
                            <p class="mb-0">Thank you for choosing DigiPharma</p>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Order Details</h5>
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
                            <div class="total-bar d-flex justify-content-between align-items-center mt-3">
                                <h5 class="mb-0 fw-bold">Total Paid</h5>
                                <h4 class="mb-0 text-success fw-bold">Rs {{ $totalAmount }}</h4>
                            </div>
                            <div class="text-center mt-4">
                                <a href="/" class="btn btn-outline-success rounded-pill px-4">
                                    <i class="fa fa-home me-1"></i> Back to Home
                                </a>
                                <a href="/profile/accountDetails" class="btn btn-success rounded-pill px-4 ms-2">
                                    <i class="fa fa-receipt me-1"></i> View Orders
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
