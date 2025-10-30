@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<style>
.checkout-section {
  padding: 80px 5%;
  background: #111;
  color: #fff;
}
.checkout-section h2 {
  color: #d4af37;
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  margin-bottom: 40px;
  text-align: center;
}
.checkout-summary {
  background: rgba(255,255,255,0.05);
  padding: 20px;
  border-radius: 12px;
  border: 1px solid #333;
  margin-bottom: 30px;
}
.checkout-summary h4 {
  color: #ffdb58;
  margin-bottom: 15px;
}
.cart-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: rgba(255,255,255,0.08);
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 10px;
  gap: 10px;
}
.cart-item img {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 8px;
}
.cart-item p {
  margin: 0;
  color: #fff;
  font-size: 0.95rem;
}
.qty-box {
  display: flex;
  align-items: center;
  gap: 8px;
}
.qty-btn {
  background: #d4af37;
  border: none;
  border-radius: 50%;
  width: 26px;
  height: 26px;
  font-weight: bold;
  color: #000;
  cursor: pointer;
}
.total {
  text-align: right;
  font-weight: 700;
  color: #ffdb58;
  margin-top: 10px;
  font-size: 1.2rem;
}

.checkout-form {
  background: rgba(255,255,255,0.05);
  padding: 30px;
  border-radius: 12px;
  border: 1px solid #333;
  box-shadow: 0 5px 20px rgba(0,0,0,0.4);
}
.checkout-form label {
  display: block;
  margin-bottom: 5px;
  color: #ffdb58;
  font-weight: 500;
}
.checkout-form input, 
.checkout-form select {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 6px;
  border: none;
  background: rgba(255,255,255,0.1);
  color: #fff;
}
.checkout-form select option {
  background: #fff;
  color: #000;
}
.checkout-form button {
  background: #d4af37;
  color: #000;
  padding: 12px 30px;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  border: none;
  width: 100%;
  transition: 0.3s;
}
.checkout-form button:hover {
  background: #ffdb58;
}
</style>

<section class="checkout-section">
  <div class="container">
    <h2>Checkout</h2>

    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">

        <!-- 🛒 Cart Summary -->
        <div class="checkout-summary">
          <h4>Your Cart</h4>
          <div id="cart-items"></div>
          <p class="total">Total: $<span id="total-price">0.00</span></p>
        </div>

        <!-- 🧾 Checkout Form -->
        <form id="checkoutForm" action="{{ route('checkout.placeOrder') }}" method="POST" class="checkout-form">
          @csrf
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" required>
          </div>

          <div class="mb-4">
            <label>Payment Method</label>
            <select name="payment_method" required>
              <option value="">Select</option>
              <option value="card">Credit/Debit Card</option>
              <option value="paypal">PayPal</option>
              <option value="cash">Cash on Delivery</option>
            </select>
          </div>

<a href="/thankyou" class="checkout-form-button">
  <button type="button" class="place-order-btn">Place Order</button>
</a>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const cartContainer = document.getElementById("cart-items");
  const totalPriceEl = document.getElementById("total-price");
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  function renderCart() {
    cartContainer.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
      cartContainer.innerHTML = "<p>Your cart is empty 🛍️</p>";
      totalPriceEl.textContent = "0.00";
      return;
    }

    cart.forEach(item => {
      const itemTotal = item.price * item.quantity;
      total += itemTotal;

      const div = document.createElement("div");
      div.classList.add("cart-item");
      div.innerHTML = `
        <img src="${item.image}" alt="${item.name}">
        <p>${item.name}</p>
        <div class="qty-box">
          <button class="qty-btn" data-id="${item.id}" data-action="decrease">-</button>
          <p>${item.quantity}</p>
          <button class="qty-btn" data-id="${item.id}" data-action="increase">+</button>
        </div>
        <p>$${itemTotal.toFixed(2)}</p>
      `;
      cartContainer.appendChild(div);
    });

    totalPriceEl.textContent = total.toFixed(2);
  }

  function updateQuantity(id, action) {
    cart = cart.map(item => {
      if (item.id == id) {
        if (action === "increase") item.quantity += 1;
        else if (action === "decrease" && item.quantity > 1) item.quantity -= 1;
      }
      return item;
    });
    localStorage.setItem("cart", JSON.stringify(cart));
    renderCart();
  }

  cartContainer.addEventListener("click", e => {
    if (e.target.classList.contains("qty-btn")) {
      const id = e.target.dataset.id;
      const action = e.target.dataset.action;
      updateQuantity(id, action);
    }
  });

  renderCart();

  // ✅ Prevent checkout if cart empty
  document.getElementById("checkoutForm").addEventListener("submit", e => {
    if (cart.length === 0) {
      e.preventDefault();
      alert("Your cart is empty!");
      return;
    }

    alert("Order placed successfully!");
    localStorage.removeItem("cart");
  });
});
</script>
@endsection
