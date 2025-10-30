@extends('layouts.app')

@section('title', 'Our Products')

@section('content')
<style>
.products-section {
  padding: 80px 5%;
  background: linear-gradient(to bottom, rgba(20,20,20,0.95), rgba(0,0,0,1));
  color: #fff;
  text-align: center;
}
.products-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.8rem;
  color: #d4af37;
  margin-bottom: 40px;
}
.products-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);  /* Fixed 3x3 grid */
  gap: 30px;
}
.product-card {
  background: rgba(255,255,255,0.05);
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  transition: transform 0.3s ease;
}
.product-card:hover {
  transform: translateY(-5px);
}
.product-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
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
.add-btn {
  margin-top: 15px;
  background: linear-gradient(135deg,#d4af37,#f5e6a2);
  color: #000;
  padding: 10px 25px;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  border: none;
  transition: 0.3s;
}
.add-btn:hover {
  background: linear-gradient(135deg,#b9972a,#ffe57f);
  transform: translateY(-2px);
}
</style>

<section class="products-section">
  <h2>Our Cameras for Rent</h2>

  @php
    $products = [
        ['id'=>1,'name'=>'Canon EOS R5','price'=>15,'image'=>'images/cameras/camera1.jpg'],
        ['id'=>2,'name'=>'Nikon Z7 II','price'=>15,'image'=>'images/cameras/camera2.jpg'],
        ['id'=>3,'name'=>'Sony Alpha A7 IV','price'=>10,'image'=>'images/cameras/camera3.jpg'],
        ['id'=>4,'name'=>'Fujifilm X-T4','price'=>20,'image'=>'images/cameras/camera4.jpg'],
        ['id'=>5,'name'=>'Panasonic Lumix S5','price'=>10,'image'=>'images/cameras/camera5.jpg'],
        ['id'=>6,'name'=>'Canon EOS 5D Mark IV','price'=>20,'image'=>'images/cameras/camera6.jpg'],
      ];
  @endphp

  <div class="products-grid">
    @foreach ($products as $product)
      <div class="product-card" 
        data-id="{{ $product['id'] }}" 
        data-name="{{ $product['name'] }}" 
        data-price="{{ $product['price'] }}" 
        data-image="{{ $product['image'] }}">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
        <div class="product-info">
          <h3>{{ $product['name'] }}</h3>
          <p>${{ $product['price'] }} / day</p>
          <button class="add-btn">Add to Cart</button>
          <a href="/product-detail-one" class="btn btn-detail">View Details</a>
        </div>
      </div>
    @endforeach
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
