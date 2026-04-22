@extends('frontend.layouts.main')
@section('main-container')
    <style>
        .shop-hero { background: linear-gradient(135deg, #1977cc 0%, #0d47a1 100%); padding: 100px 0 50px; color: #fff; text-align: center; }
        .shop-hero h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 8px; color: #fff; }
        .shop-hero p { font-size: 1.1rem; opacity: 0.9; }
        .shop-section { padding: 40px 0 60px; background: #f8f9fa; }
        .medicine-grid-card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: transform 0.2s, box-shadow 0.2s; overflow: hidden; cursor: pointer; height: 100%; }
        .medicine-grid-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        .medicine-grid-card .card-img-top { height: 200px; object-fit: cover; }
        .medicine-grid-card .card-body { padding: 16px; }
        .medicine-name { font-weight: 700; font-size: 1rem; color: #2c3e50; margin-bottom: 4px; }
        .medicine-price-tag { color: #1977cc; font-weight: 700; font-size: 1.1rem; }
        .medicine-desc { color: #6c757d; font-size: 0.85rem; margin-bottom: 10px; }
        .btn-cart-add { border-radius: 8px; font-weight: 600; font-size: 0.85rem; }
        .qty-control { display: inline-flex; align-items: center; border: 1px solid #dee2e6; border-radius: 20px; overflow: hidden; background: #fff; }
        .qty-control button { border: none; background: transparent; padding: 4px 10px; font-size: 12px; }
        .qty-control input { width: 36px; border: none; text-align: center; font-size: 0.85rem; font-weight: 600; }
        .prescribed-badge { position: absolute; top: 12px; left: 12px; z-index: 2; font-size: 0.7rem; padding: 4px 12px; border-radius: 20px; font-weight: 600; }
        .shop-modal .modal-content { border-radius: 16px; overflow: hidden; }
        .shop-modal .modal-header { border: none; padding-bottom: 0; }
        .shop-modal .medicine-detail-img { border-radius: 12px; }
        .shop-modal .detail-info { background: #f8f9fa; border-radius: 12px; padding: 16px; }
        .search-box { max-width: 400px; }
    </style>

    {{-- Shop Hero --}}
    <section class="shop-hero">
        <div class="container">
            <h2><i class="fa-solid fa-pills me-2"></i>Medicine Shop</h2>
            <p>Browse and purchase your prescribed medicines online</p>
            @isset($appointments)
                @foreach ($appointments as $appointment)
                    @if (!empty($appointment->prescription->medications))
                        <div class="mt-3">
                            <span class="badge bg-light text-dark px-3 py-2" style="font-size: 0.9rem;">
                                <i class="fa-solid fa-prescription me-1"></i> {{ $msg }}
                            </span>
                        </div>
                        @break
                    @endif
                @endforeach
            @endisset
        </div>
    </section>

    {{-- Medicine Grid --}}
    <section class="shop-section">
        <div class="container">
            <div class="row g-4">
                @php $medicineList = Auth()->check() ? $combinedMedicines : $medicines; @endphp
                @foreach ($medicineList as $medicine)
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="card medicine-grid-card position-relative">
                            @if(Auth()->check() && isset($combinedMedicines))
                                @php
                                    $isPrescribed = false;
                                    if(isset($appointments)) {
                                        foreach($appointments as $appt) {
                                            if($appt->prescription && \Illuminate\Support\Str::contains(
                                                \Illuminate\Support\Str::lower($medicine->name),
                                                array_map('trim', array_map('strtolower', explode(',', $appt->prescription->medications)))
                                            )) {
                                                $isPrescribed = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                @if($isPrescribed)
                                    <span class="badge bg-warning text-dark prescribed-badge">
                                        <i class="fa-solid fa-prescription me-1"></i> Prescribed
                                    </span>
                                @endif
                            @endif
                            <img src="{{ asset('uploads/' . $medicine->img) }}" class="card-img-top"
                                alt="{{ $medicine->name }}" data-bs-toggle="modal"
                                data-bs-target="#medicineModalId{{ $medicine->id }}">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-1"
                                    data-bs-toggle="modal" data-bs-target="#medicineModalId{{ $medicine->id }}">
                                    <h6 class="medicine-name">{{ $medicine->name }}</h6>
                                    <span class="medicine-price-tag">Rs {{ $medicine->unitprice }}</span>
                                </div>
                                <p class="medicine-desc">{{ Illuminate\Support\Str::limit($medicine->description, 50) }}</p>
                                @if(Auth()->check())
                                <form action="{{ route('carts.store') }}" method="POST" class="mt-auto">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $user_id ?? '' }}">
                                    <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="qty-control">
                                            <button type="button"
                                                onclick="this.parentNode.querySelector('input').stepDown()">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <input type="number" name="quantity" min="1" max="20" value="1" readonly>
                                            <button type="button"
                                                onclick="this.parentNode.querySelector('input').stepUp()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm btn-cart-add flex-grow-1">
                                            <i class="fa-solid fa-cart-plus me-1"></i> Add
                                        </button>
                                    </div>
                                </form>
                                @else
                                <div class="mt-auto">
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100 btn-cart-add">
                                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login to Buy
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Medicine Detail Modal --}}
                    <div class="modal fade shop-modal" id="medicineModalId{{ $medicine->id }}" tabindex="-1"
                        data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">{{ $medicine->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-5">
                                            <img class="img-fluid w-100 medicine-detail-img"
                                                src="{{ asset('uploads/' . $medicine->img) }}" alt="{{ $medicine->name }}">
                                        </div>
                                        <div class="col-md-7">
                                            <div class="detail-info mb-3">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="fw-bold">Price</span>
                                                    <span class="medicine-price-tag">Rs {{ $medicine->unitprice }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="fw-bold">Dose</span>
                                                    <span>{{ $medicine->dose }} Mg</span>
                                                </div>
                                            </div>
                                            <p class="text-muted">{{ $medicine->description }}</p>
                                            @if(Auth()->check())
                                            <form action="{{ route('carts.store') }}" method="POST" class="mt-3">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $user_id ?? '' }}">
                                                <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="qty-control">
                                                        <button type="button"
                                                            onclick="this.parentNode.querySelector('input').stepDown()">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                        <input type="number" name="quantity" min="1" max="20" value="1" readonly>
                                                        <button type="button"
                                                            onclick="this.parentNode.querySelector('input').stepUp()">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-cart-add">
                                                        <i class="fa-solid fa-cart-plus me-1"></i> Add to Cart
                                                    </button>
                                                </div>
                                            </form>
                                            @else
                                            <div class="mt-3">
                                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-cart-add">
                                                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login to Buy
                                                </a>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">
                @if(Auth()->check())
                    {{ $paginator->links() }}
                @else
                    {{ $medicines->links() }}
                @endif
            </div>
        </div>
    </section>
@endsection
