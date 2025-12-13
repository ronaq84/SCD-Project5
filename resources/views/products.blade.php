@extends('layouts.app')

@section('title', 'Camera Rentals')

@section('content')
<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">📷 Camera Rentals</h2>

        <a href="{{ url('/cart') }}" class="btn btn-outline-light">
            Cart
            <span id="cartHeaderCount" class="badge bg-danger ms-1">0</span>
        </a>
    </div>

    <!-- Products -->
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-md-4">
                <div class="card h-100 shadow bg-dark text-light border-secondary">

                    <img
                        src="{{ $product->image }}"
                        class="card-img-top"
                        alt="{{ $product->name }}"
                        onerror="this.src='https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=800&q=80'"
                        style="height:200px;object-fit:cover;"
                    >

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>

                        <p class="fw-bold mb-3">
                            ${{ number_format($product->price, 2) }} / day
                        </p>

                        <button
                            class="btn btn-outline-light mt-auto add-to-cart"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-price="{{ $product->price }}"
                            data-image="{{ $product->image }}"
                        >
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Bootstrap Toast -->
<div
    id="notification"
    class="toast position-fixed top-0 end-0 m-3 text-bg-success border-0"
    role="alert"
>
    <div class="d-flex">
        <div class="toast-body"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const product = {
                id: this.dataset.id,
                name: this.dataset.name,
                price: this.dataset.price,
                image: this.dataset.image,
                quantity: 1
            };
            addToCart(product, this);
        });
    });
});

function addToCart(product, button) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    const index = cart.findIndex(item => item.id === product.id);
    index !== -1 ? cart[index].quantity++ : cart.push(product);

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();

    showToast(product.name + ' added to cart');

    button.disabled = true;
    button.textContent = 'Added ✓';

    setTimeout(() => {
        button.disabled = false;
        button.textContent = 'Add to Cart';
    }, 1200);
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    document.getElementById('cartHeaderCount').textContent =
        cart.reduce((sum, item) => sum + item.quantity, 0);
}

function showToast(message) {
    const toastEl = document.getElementById('notification');
    toastEl.querySelector('.toast-body').textContent = message;
    new bootstrap.Toast(toastEl).show();
}
</script>
@endsection
