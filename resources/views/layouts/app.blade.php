<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | The R Studio</title>

  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap');

    :root {
      --grey: #555;
      --black: #0f0f0f;
      --white: #fff;
      --gold: #d4af37;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--black);
      color: var(--white);
      margin: 0;
      padding: 0;
    }

    /* ✅ Navbar */
    nav.navbar {
      background: linear-gradient(to bottom, var(--grey) 0%, var(--black) 100%);
      border-bottom: 2px solid var(--gold);
      padding: 10px 5%;
    }

    .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      color: var(--white) !important;
    }

    .navbar-nav .nav-link {
      color: var(--white) !important;
      font-weight: 500;
      margin: 0 5px;
      transition: 0.3s;
    }

    .navbar-nav .nav-link:hover {
      color: var(--gold) !important;
    }

    .navbar-nav .nav-item {
      position: relative;
    }

    .navbar-nav .nav-link .cart-count {
      background-color: var(--gold);
      color: var(--black);
      border-radius: 50%;
      padding: 0.2rem 0.6rem;
      position: absolute;
      top: -10px;
      right: -10px;
      font-size: 0.8rem;
    }

    /* ✅ Hero Section */
    .hero {
      background: url('https://images.unsplash.com/photo-1504203700686-0f1759287af0?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
      height: 90vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--white);
      position: relative;
    }

    .hero::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: 0;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      padding: 0 10px;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3.5rem;
      color: var(--gold);
    }

    .btn {
      background: var(--grey);
      color: var(--white);
      padding: 12px 25px;
      border-radius: 30px;
      font-weight: 600;
      text-decoration: none;
      margin-top: 20px;
      transition: 0.3s;
    }

    .btn:hover {
      background: var(--white);
      color: var(--black);
    }

    /* ✅ Footer */
    footer {
      background: var(--black);
      color: var(--white);
      text-align: center;
      padding: 20px;
      margin-top: 60px;
      border-top: 2px solid var(--gold);
    }
  </style>
</head>
<body>

  <!-- ✅ Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">
      <a href="{{ url('/') }}" class="navbar-brand">The R Studio</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end text-lg-end text-start" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/products') }}">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/admin/products') }}">Admin</a></li>

          <li class="nav-item">
            <a class="nav-link" href="{{ url('/cart') }}">Cart <span class="cart-count" id="cart-count">0</span></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
    @yield('content')
  </main>

  <footer>
    &copy; {{ date('Y') }} The R Studio | Designed with ❤️ by Ronaq
  </footer>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- 🛒 Cart JS -->
  <script>
    // Initialize the cart count from local storage
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartCountElement = document.getElementById('cart-count');

    // Function to update the cart count in the navbar
    function updateCartCount() {
      cartCountElement.textContent = cart.length;
    }

    // Listen for adding items to the cart and update the cart
    function addToCart(product) {
      cart.push(product);
      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartCount();
    }

    // Initial update of cart count when the page loads
    updateCartCount();

    // Sample add to cart (Replace with actual functionality)
    // Example: Add a product with ID, name, and price
    function sampleAddToCart() {
      const sampleProduct = { id: 1, name: 'Sample Product', price: 20 };
      addToCart(sampleProduct);
    }
  </script>

</body>
</html>
