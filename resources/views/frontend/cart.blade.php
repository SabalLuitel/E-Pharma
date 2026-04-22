@extends('frontend.layouts.main')
@section('main-container')
    <style>
        .cart-section { padding: 80px 0 40px; background: #f8f9fa; min-height: 60vh; }
        .cart-card { border: none; border-radius: 16px; box-shadow: 0 2px 20px rgba(0,0,0,0.06); overflow: hidden; }
        .cart-item { transition: background 0.2s; border-radius: 12px; }
        .cart-item:hover { background: #f0f4ff; }
        .cart-item img { border-radius: 10px; object-fit: cover; width: 70px; height: 70px; }
        .quantity-input { width: 48px; text-align: center; border: 1px solid #dee2e6; border-radius: 6px; font-weight: 600; }
        .summary-card { background: linear-gradient(135deg, #1977cc 0%, #0d47a1 100%); border-radius: 16px; color: #fff; }
        .summary-card h3, .summary-card h5 { color: #fff; }
        .summary-card hr { border-color: rgba(255,255,255,0.2); }
        .btn-pay { background: #fff; color: #1977cc; font-weight: 700; border-radius: 10px; padding: 12px 32px; border: none; transition: all 0.3s; }
        .btn-pay:hover { background: #e3f2fd; transform: translateY(-1px); }
        .medicine-browse { padding: 40px 0 60px; }
        .medicine-card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: transform 0.2s, box-shadow 0.2s; overflow: hidden; }
        .medicine-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .medicine-card img { height: 180px; object-fit: cover; width: 100%; }
        .medicine-card .card-body { padding: 16px; }
        .medicine-price { color: #1977cc; font-weight: 700; font-size: 1.1rem; }
        .badge-stock { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; }
        .section-heading { font-size: 1.6rem; font-weight: 700; color: #2c3e50; position: relative; padding-bottom: 10px; }
        .section-heading::after { content: ''; position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background: #1977cc; border-radius: 2px; }
        .empty-cart { text-align: center; padding: 60px 20px; }
        .empty-cart i { font-size: 4rem; color: #ccc; margin-bottom: 16px; }
        .btn-add-cart { border-radius: 8px; font-weight: 600; font-size: 0.85rem; }
        .delete-btn { color: #dc3545; transition: color 0.2s; }
        .delete-btn:hover { color: #a71d2a; }
    </style>

    {{-- Cart Section --}}
    <section class="cart-section">
        <div class="container">
            <div class="row g-4">
                {{-- Cart Items --}}
                <div class="col-lg-8">
                    <div class="cart-card card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="section-heading mb-0">Shopping Cart</h3>
                                <a href="/shop" class="text-decoration-none" style="color: #1977cc;">
                                    <i class="fas fa-long-arrow-alt-left me-1"></i> Continue Shopping
                                </a>
                            </div>

                            @if($cart->count() > 0)
                                @foreach ($cart as $item)
                                    <div id="{{ $item->id }}" class="cart-item p-3 mb-3">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <img src="{{ asset('uploads/' . $item->medicine->img) }}" alt="{{ $item->medicine->name }}">
                                            </div>
                                            <div class="col">
                                                <h6 class="mb-1 fw-bold">{{ $item->medicine->name }}</h6>
                                                <small class="text-muted">Rs {{ $item->medicine->unitprice }} each</small>
                                            </div>
                                            <div class="col-auto d-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle minus"
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepDown(); test(this);"
                                                    style="width:32px;height:32px;padding:0;">
                                                    <i class="fa fa-minus" style="font-size:10px;"></i>
                                                </button>
                                                <input type="number" name="quantity" id="quantity{{ $item->id }}"
                                                    min="1" max="20" class="quantity-input"
                                                    value="{{ $item->quantity }}" readonly>
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle plus"
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepUp(); test(this);"
                                                    style="width:32px;height:32px;padding:0;">
                                                    <i class="fa fa-plus" style="font-size:10px;"></i>
                                                </button>
                                            </div>
                                            <div class="col-auto text-end" style="min-width: 80px;">
                                                <input type="hidden" class="price" data-price-id="{{ $item->id }}"
                                                    value="{{ $item->medicine->unitprice }}">
                                                <span class="fw-bold" id="finalPrice{{ $item->id }}"></span>
                                                <script>
                                                    (function(){
                                                        var q = parseInt(document.getElementById("quantity{{ $item->id }}").value);
                                                        var p = parseInt("{{ $item->medicine->unitprice }}");
                                                        document.getElementById("finalPrice{{ $item->id }}").textContent = "Rs " + (q * p);
                                                    })();
                                                </script>
                                            </div>
                                            <div class="col-auto">
                                                <a href="#!" class="delete-btn" data-bs-toggle="modal"
                                                    data-bs-target="#modalId{{ $item->id }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Delete Modal --}}
                                    <div class="modal fade" id="modalId{{ $item->id }}" tabindex="-1"
                                        data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content" style="border-radius: 14px;">
                                                <div class="modal-header border-0 pb-0">
                                                    <h6 class="modal-title fw-bold">Remove Item?</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body pt-2">
                                                    <p class="text-muted mb-0">Remove <strong>{{ $item->medicine->name }}</strong> from your cart?</p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <form action="{{ route('carts.destroy', $item->id) }}" method="POST">
                                                        @method('delete')
                                                        @csrf
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fa-solid fa-trash-can me-1"></i> Remove
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="empty-cart">
                                    <i class="fa-solid fa-cart-shopping d-block"></i>
                                    <h5 class="text-muted">Your cart is empty</h5>
                                    <p class="text-muted">Browse medicines below or visit the <a href="/shop">shop</a> to add items.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="col-lg-4">
                    <div class="summary-card p-4">
                        <h3 class="fw-bold mb-4">Order Summary</h3>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items ({{ $cart->count() }})</span>
                            <span class="mainSubtotal"></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0">Total</h5>
                            <h5 class="mb-0 mainTotal"></h5>
                        </div>
                        @if($cart->count() > 0)
                            <form action="{{ route('esewa.pay') }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-pay w-100">
                                    <i class="fa-solid fa-lock me-1"></i> Pay with eSewa
                                </button>
                            </form>
                        @else
                            <a href="/shop" class="btn btn-pay w-100 text-center">Browse Shop</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Browse Medicines Section --}}
    @isset($medicines)
    <section class="medicine-browse">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="section-heading">Browse Medicines</h3>
                <a href="/shop" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    View All <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach ($medicines as $medicine)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card medicine-card h-100">
                            <img src="{{ asset('uploads/' . $medicine->img) }}" class="card-img-top"
                                alt="{{ $medicine->name }}">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold mb-0">{{ $medicine->name }}</h6>
                                    <span class="medicine-price">Rs {{ $medicine->unitprice }}</span>
                                </div>
                                <p class="text-muted small mb-2">{{ $medicine->dose }} Mg</p>
                                <p class="text-muted small flex-grow-1">{{ Illuminate\Support\Str::limit($medicine->description, 60) }}</p>
                                @if($medicine->quantity > 0)
                                    <span class="badge bg-success badge-stock mb-2 align-self-start">In Stock</span>
                                @else
                                    <span class="badge bg-danger badge-stock mb-2 align-self-start">Out of Stock</span>
                                @endif
                                <form action="{{ route('carts.store') }}" method="POST" class="mt-auto">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $user_id ?? '' }}">
                                    <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-flex align-items-center border rounded-pill overflow-hidden">
                                            <button type="button" class="btn btn-sm px-2 border-0"
                                                onclick="this.parentNode.querySelector('input').stepDown()">
                                                <i class="fa fa-minus" style="font-size:10px;"></i>
                                            </button>
                                            <input type="number" name="quantity" min="1" max="20"
                                                value="1" style="width:36px; border:none; text-align:center; font-size:0.85rem;" readonly>
                                            <button type="button" class="btn btn-sm px-2 border-0"
                                                onclick="this.parentNode.querySelector('input').stepUp()">
                                                <i class="fa fa-plus" style="font-size:10px;"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm btn-add-cart flex-grow-1"
                                            {{ $medicine->quantity <= 0 ? 'disabled' : '' }}>
                                            <i class="fa-solid fa-cart-plus me-1"></i> Add
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $medicines->links() }}
            </div>
        </div>
    </section>
    @endisset

    <script>
        function test(elem) {
            if (elem.classList.contains('minus')) {
                var quantity = parseInt(elem.nextElementSibling.value);
            } else if (elem.classList.contains('plus')) {
                var quantity = parseInt(elem.parentElement.children[1].value);
            }
            const id = elem.closest('.cart-item').getAttribute('id');
            fetch(`{{ url('/api/cart/update') }}/${id}`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ quantity: quantity }),
            }).then(res => {
                if (res.status == 200) {
                    var priceEl = elem.closest('.cart-item').querySelector('.price');
                    var pricePerItem = parseInt(priceEl.value);
                    var finalEl = elem.closest('.cart-item').querySelector('[id^="finalPrice"]');
                    finalEl.textContent = "Rs " + (quantity * pricePerItem);
                    calculateTotal();
                }
            });
        }

        function calculateTotal() {
            const elements = document.querySelectorAll('[id^="finalPrice"]');
            let sum = 0;
            elements.forEach(el => {
                var val = el.textContent.replace(/[^0-9]/g, '');
                sum += parseInt(val) || 0;
            });
            document.querySelectorAll('.mainTotal, .mainSubtotal').forEach(el => {
                el.textContent = "Rs " + sum;
            });
        }
        calculateTotal();
    </script>
@endsection
