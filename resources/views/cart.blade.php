@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">

    <!-- Cart Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">🛒 Shopping Cart</h2>
        <div>
            <span class="badge bg-danger" id="cartCount">0 items</span>
            <button class="btn btn-outline-danger ms-2" onclick="clearCart()">Clear Cart</button>
        </div>
    </div>

    <!-- Cart Items -->
    <div id="cartContent" class="row g-3">
        <!-- Empty cart placeholder -->
        <div class="col-12" id="emptyCart">
            <div class="card text-center bg-dark text-light border-secondary p-5">
                <h4>Your cart is empty</h4>
                <p>Add some products to get started!</p>
                <a href="/products" class="btn btn-outline-light mt-3">Continue Shopping</a>
            </div>
        </div>
    </div>

    <!-- Cart Summary -->
    <div id="cartSummary" class="card bg-dark text-light border-secondary mt-4 p-3" style="display:none;">
        <div class="d-flex justify-content-between mb-2">
            <span>Subtotal:</span>
            <span id="subtotal">$0.00</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span>Shipping:</span>
            <span id="shipping">$10.00</span>
        </div>
        <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2">
            <span>Total:</span>
            <span id="total">$0.00</span>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="/products" class="btn btn-outline-light flex-fill">Continue Shopping</a>
            <button class="btn btn-success flex-fill" onclick="checkout()">Proceed to Checkout</button>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadCart();
});

function loadCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContent = document.getElementById('cartContent');
    const cartSummary = document.getElementById('cartSummary');
    const cartCount = document.getElementById('cartCount');

    // Update cart count
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems + ' item' + (totalItems !== 1 ? 's' : '');

    // Empty cart
    if (cart.length === 0) {
        cartContent.innerHTML = `
            <div class="col-12">
                <div class="card text-center bg-dark text-light border-secondary p-5">
                    <h4>Your cart is empty</h4>
                    <p>Add some products to get started!</p>
                    <a href="/products" class="btn btn-outline-light mt-3">Continue Shopping</a>
                </div>
            </div>
        `;
        cartSummary.style.display = 'none';
        return;
    }

    cartSummary.style.display = 'block';

    // Build cart items
    let html = '';
    let subtotal = 0;

    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;

        html += `
        <div class="col-12">
            <div class="card bg-dark text-light border-secondary d-flex flex-row align-items-center p-3">
                <img src="${item.image || 'https://via.placeholder.com/80'}" 
                     class="img-thumbnail me-3" style="width:80px; height:80px; object-fit:cover;" 
                     alt="${item.name}">
                <div class="flex-grow-1">
                    <div class="fw-bold">${item.name}</div>
                    <div>$${parseFloat(item.price).toFixed(2)} / day</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-light btn-sm" onclick="changeQuantity(${index}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn btn-outline-light btn-sm" onclick="changeQuantity(${index}, 1)">+</button>
                </div>
                <div class="ms-3 fw-bold">$${itemTotal.toFixed(2)}</div>
                <button class="btn btn-outline-danger ms-3" onclick="removeItem(${index})">Remove</button>
            </div>
        </div>
        `;
    });

    cartContent.innerHTML = html;

    // Totals
    const shipping = 10.00;
    const total = subtotal + shipping;
    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('shipping').textContent = '$' + shipping.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}

// Increase/decrease quantity
function changeQuantity(index, delta) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (!cart[index]) return;

    cart[index].quantity += delta;

    if (cart[index].quantity < 1) {
        // Remove if quantity is less than 1
        cart.splice(index, 1);
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
}

// Remove single item
function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (!cart[index]) return;

    if (confirm('Remove this item from cart?')) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart();
    }
}

// Clear entire cart
function clearCart() {
    if (confirm('Clear all items from cart?')) {
        localStorage.removeItem('cart');
        loadCart();
    }
}

// Checkout
function checkout() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    alert('Proceeding to checkout!\nTotal items: ' + cart.reduce((sum, i) => sum + i.quantity, 0));
}

</script>
@endsection
