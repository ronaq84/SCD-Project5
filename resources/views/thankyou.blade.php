@extends('layouts.app')

@section('content')
<style>
/* ===== THANK YOU PAGE ===== */
.thankyou-section {
  padding: 80px 5%;
  background: #111;
  color: #fff;
  text-align: center;
}
.thankyou-section h2 {
  color: #d4af37;
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  margin-bottom: 40px;
  text-align: center;
}
.thankyou-message {
  font-size: 1.2rem;
  color: #fff;
  margin: 20px auto;
  max-width: 800px;
  line-height: 1.8;
  font-family: 'Poppins', sans-serif;
}
.thankyou-message p {
  color: #ccc;
  font-size: 1rem;
  line-height: 1.8;
}
.thankyou-message a {
  background-color: #d4af37;
  color: #000;
  padding: 12px 35px;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}
.thankyou-message a:hover { background-color: #b9972a; transform: translateY(-3px); }
</style>

<section class="thankyou-section">
  <h2>Thank You for Your Order!</h2>
  <div class="thankyou-message">
    <p>Your order has been successfully placed. Our team will contact you shortly with more details. We appreciate your business!</p>
    <a href="{{ url('/') }}">Return to Home</a>
  </div>
</section>
@endsection
