@extends('layouts.app')
@section('title', 'Camera Details')

@section('content')
<style>
.detail-section {
  padding: 80px 5%;
  background: linear-gradient(to bottom, rgba(85,85,85,0.8), rgba(15,15,15,1));
  color: #fff;
  text-align: center;
}
.detail-card {
  max-width: 700px;
  margin: auto;
  background: rgba(255,255,255,0.05);
  border: 1px solid #333;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}
.detail-card img {
  width: 100%;
  height: 350px;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 20px;
}
.detail-card h3 {
  font-size: 2rem;
  color: #ffdb58;
  margin-bottom: 10px;
}
.detail-card p {
  color: #ddd;
  font-size: 1.1rem;
  margin-bottom: 15px;
}
.add-btn {
  background: linear-gradient(135deg, #d4af37, #f5e6a2);
  color: #000;
  padding: 10px 25px;
  border-radius: 30px;
  font-weight: 600;
  text-decoration: none;
  transition: .3s;
  border: none;
  cursor: pointer;
}
.add-btn:hover {
  background: linear-gradient(135deg, #b9972a, #ffe57f);
  transform: translateY(-3px);
}
.review-section {
  margin-top: 50px;
  text-align: left;
  background: rgba(255,255,255,0.05);
  padding: 20px;
  border-radius: 10px;
}
.review-section h4 {
  color: #ffdb58;
  margin-bottom: 15px;
}
.review {
  border-bottom: 1px solid #333;
  padding: 10px 0;
}
.review:last-child {
  border-bottom: none;
}
.review strong {
  color: #ffdb58;
}
.product-info {
  padding: 20px;
}
.product-info h3 {
  font-size: 1.3rem;
  color: #ffdb58;
  margin-bottom: 10px;
}
.product-info p {
  font-size: 1rem;
  color: #ccc;
}
</style>

<section class="detail-section">
  <div class="detail-card product-card"
       data-id="1"
       data-name="Canon EOS R5"
       data-price="15"
       data-image="{{ asset('images/cameras/camera1.jpg') }}">
       
    <img src="{{ asset('images/cameras/camera1.jpg') }}" alt="Canon EOS R5">
    <h3>Canon EOS R5</h3>
    <p><strong>Rent:</strong> $15/day</p>
    <p>The Canon EOS R5 delivers exceptional image quality and advanced autofocus performance, making it perfect for professionals and enthusiasts alike.</p>
    <div class="product-info">
    <button class="add-btn">Add to Cart</button>
          <a href="/products" class="btn btn-detail">Go Back</a>
    </div>
  </div>

  <div class="review-section">
    <h4>Customer Reviews</h4>
    <div class="review">
      <strong>Ali Khan:</strong>
      <p>Amazing quality camera, perfect for shoots. Totally worth the rent!</p>
    </div>
    <div class="review">
      <strong>Sara Ahmed:</strong>
      <p>The autofocus is lightning fast! I used it for a wedding and got incredible shots.</p>
    </div>
    <div class="review">
      <strong>Usman Tariq:</strong>
      <p>Battery life could be better, but overall performance is top-notch.</p>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.add-btn').forEach(button => {
  button.addEventListener('click', e => {
    const card = e.target.closest('.product-card');
    const product = {
      id: card.dataset.id,
      name: card.dataset.name,
      price: parseFloat(card.dataset.price),
      image: card.dataset.image,
      quantity: 1
    };

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Check if product exists — if yes, increase quantity instead of blocking
    const existing = cart.find(item => item.id == product.id);
    if (existing) {
      existing.quantity += 1;
      // alert(`${product.name} quantity increased to ${existing.quantity}!`);
    } else {
      cart.push(product);
      // alert(`${product.name} added to cart!`);
    }

    // Save updated cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Reload page to reflect the changes
    window.location.reload();
  });
});
</script>

@endsection
