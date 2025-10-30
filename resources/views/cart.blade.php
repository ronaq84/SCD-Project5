@extends('layouts.app')
@section('title', 'Your Cart')

@section('content')
<style>
.cart-section {
  padding: 80px 5%;
  background: linear-gradient(to bottom, rgba(85,85,85,0.8), rgba(15,15,15,1));
  color: #fff;
  text-align: center;
}
.cart-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.8rem;
  color: #d4af37;
  margin-bottom: 40px;
}
.cart-table {
  width: 100%;
  max-width: 900px;
  margin: auto;
  border-collapse: collapse;
  background: rgba(255,255,255,0.05);
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}
.cart-table th, .cart-table td {
  padding: 15px;
  border-bottom: 1px solid #444;
  text-align: center;
}
.cart-table th {
  background: rgba(212,175,55,0.15);
  color: #ffdb58;
}
.cart-table td img {
  width: 80px;
  height: 60px;
  border-radius: 8px;
  object-fit: cover;
}
.qty-controls {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
}
.qty-btn {
  background: #d4af37;
  border: none;
  color: #000;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  font-weight: 700;
  cursor: pointer;
}
.qty-btn:hover {
  background: #ffdb58;
}
.remove-btn {
  background: linear-gradient(135deg, #ff5555, #ff9999);
  color: #000;
  border: none;
  padding: 8px 15px;
  border-radius: 25px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}
.remove-btn:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #ff3333, #ff7777);
}
.total {
  font-size: 1.3rem;
  margin-top: 30px;
  color: #ffdb58;
}
.checkout-btn {
  display: inline-block;
  background: linear-gradient(135deg,#d4af37,#f5e6a2);
  color: #000;
  padding: 12px 30px;
  border-radius: 30px;
  font-weight: 600;
  text-decoration: none;
  margin-top: 25px;
  transition: all 0.3s ease;
}
.checkout-btn:hover {
  background: linear-gradient(135deg,#b9972a,#ffe57f);
  transform: translateY(-3px);
}
.empty-cart {
  font-size: 1.2rem;
  color: #ccc;
  margin-top: 50px;
}
</style>

<section class="cart-section">
  <h2>Your Rental Cart</h2>

  <table class="cart-table" id="cart-table" style="display:none;">
    <thead>
      <tr>
        <th>Image</th>
        <th>Camera</th>
        <th>Price/Day</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="cart-body"></tbody>
  </table>

  <div class="total" id="total"></div>
  <a href="{{ url('/checkout') }}" class="checkout-btn" id="checkout-btn" style="display:none;">Proceed to Checkout</a>

  <p class="empty-cart" id="empty-msg" style="display:none;">Your cart is empty. Go add some cameras!</p>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  const tbody = document.getElementById('cart-body');
  const totalDiv = document.getElementById('total');
  const emptyMsg = document.getElementById('empty-msg');
  const cartTable = document.getElementById('cart-table');
  const checkoutBtn = document.getElementById('checkout-btn');

  const renderCart = () => {
    tbody.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
      emptyMsg.style.display = 'block';
      cartTable.style.display = 'none';
      checkoutBtn.style.display = 'none';
      totalDiv.innerHTML = '';
      return;
    }

    cartTable.style.display = 'table';
    checkoutBtn.style.display = 'inline-block';
    emptyMsg.style.display = 'none';

    cart.forEach(item => {
      const subtotal = item.price * item.quantity;
      total += subtotal;

      const row = `
        <tr>
          <td><img src="${item.image}" alt="${item.name}"></td>
          <td>${item.name}</td>
          <td>$${item.price}</td>
          <td>
            <div class="qty-controls">
              <button class="qty-btn decrease" data-id="${item.id}">-</button>
              <span>${item.quantity}</span>
              <button class="qty-btn increase" data-id="${item.id}">+</button>
            </div>
          </td>
          <td>$${subtotal}</td>
          <td><button class="remove-btn" data-id="${item.id}">Remove</button></td>
        </tr>`;
      tbody.insertAdjacentHTML('beforeend', row);
    });

    totalDiv.innerHTML = `<strong>Total Rent per Day:</strong> $${total}`;
  };

  // Event delegation for +, -, remove
  document.addEventListener('click', e => {
    const id = e.target.dataset.id;

    if (e.target.classList.contains('increase')) {
      const item = cart.find(i => i.id == id);
      item.quantity++;
    } else if (e.target.classList.contains('decrease')) {
      const item = cart.find(i => i.id == id);
      if (item.quantity > 1) item.quantity--;
      else cart = cart.filter(i => i.id != id); // remove if 0
    } else if (e.target.classList.contains('remove-btn')) {
      cart = cart.filter(i => i.id != id);
    } else {
      return;
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
  });

  renderCart();
});
</script>
@endsection
