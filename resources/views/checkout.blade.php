@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">

    <!-- Checkout Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">💳 Checkout</h2>
        <div>
            <a href="/cart" class="btn btn-outline-light">
                ← Back to Cart
            </a>
        </div>
    </div>

    <!-- Checkout Steps -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center text-center">
                <div class="text-success">
                    <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <span class="text-white">1</span>
                    </div>
                    <div class="mt-1 small">Cart</div>
                </div>
                <div class="flex-grow-1 border-top border-success mx-2"></div>
                <div class="text-success">
                    <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <span class="text-white">2</span>
                    </div>
                    <div class="mt-1 small">Details</div>
                </div>
                <div class="flex-grow-1 border-top border-secondary mx-2"></div>
                <div class="text-secondary">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <span class="text-white">3</span>
                    </div>
                    <div class="mt-1 small">Payment</div>
                </div>
                <div class="flex-grow-1 border-top border-secondary mx-2"></div>
                <div class="text-secondary">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <span class="text-white">4</span>
                    </div>
                    <div class="mt-1 small">Confirm</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Order Summary -->
        <div class="col-lg-5 mb-4">
            <div class="card bg-dark text-light border-secondary sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div id="orderSummary">
                        <!-- Order items will be loaded here -->
                        <div class="text-center py-4">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-top border-secondary pt-3 mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="orderSubtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="orderShipping">$10.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (10%):</span>
                            <span id="orderTax">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5 border-top border-light pt-2">
                            <span>Total:</span>
                            <span id="orderTotal">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Checkout Form -->
        <div class="col-lg-7">
            <div class="card bg-dark text-light border-secondary">
                <div class="card-header">
                    <h5 class="mb-0">Shipping & Contact Information</h5>
                </div>
                <div class="card-body">
                    <form id="checkoutForm">
                        <!-- Contact Information -->
                        <div class="mb-4">
                            <h6 class="border-bottom border-secondary pb-2 mb-3">Contact Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label">First Name *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="lastName" required>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control bg-secondary border-secondary text-light" 
                                           id="email" required>
                                </div>
                                <div class="col-12">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control bg-secondary border-secondary text-light" 
                                           id="phone" required>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="mb-4">
                            <h6 class="border-bottom border-secondary pb-2 mb-3">Shipping Address</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="address" class="form-label">Street Address *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="address" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="city" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="state" class="form-label">State *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="state" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="zipCode" class="form-label">ZIP Code *</label>
                                    <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                           id="zipCode" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label">Country *</label>
                                    <select class="form-select bg-secondary border-secondary text-light" id="country" required>
                                        <option value="">Select Country</option>
                                        <option value="US">United States</option>
                                        <option value="CA">Canada</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="AU">Australia</option>
                                        <option value="IN">India</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Rental Period -->
                        <div class="mb-4">
                            <h6 class="border-bottom border-secondary pb-2 mb-3">Rental Period</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="startDate" class="form-label">Start Date *</label>
                                    <input type="date" class="form-control bg-secondary border-secondary text-light" 
                                           id="startDate" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="endDate" class="form-label">End Date *</label>
                                    <input type="date" class="form-control bg-secondary border-secondary text-light" 
                                           id="endDate" required>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted">Minimum rental period: 1 day. Prices are calculated per day.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <h6 class="border-bottom border-secondary pb-2 mb-3">Payment Method</h6>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" 
                                           id="creditCard" value="creditCard" checked>
                                    <label class="form-check-label" for="creditCard">
                                        Credit/Debit Card
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" 
                                           id="paypal" value="paypal">
                                    <label class="form-check-label" for="paypal">
                                        PayPal
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" 
                                           id="cash" value="cash">
                                    <label class="form-check-label" for="cash">
                                        Cash on Delivery
                                    </label>
                                </div>
                            </div>

                            <!-- Credit Card Details (shown by default) -->
                            <div id="creditCardDetails">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="cardNumber" class="form-label">Card Number *</label>
                                        <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                               id="cardNumber" placeholder="1234 5678 9012 3456">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="expiryDate" class="form-label">Expiry Date *</label>
                                        <input type="month" class="form-control bg-secondary border-secondary text-light" 
                                               id="expiryDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="cvv" class="form-label">CVV *</label>
                                        <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                               id="cvv" placeholder="123">
                                    </div>
                                    <div class="col-12">
                                        <label for="cardName" class="form-label">Name on Card *</label>
                                        <input type="text" class="form-control bg-secondary border-secondary text-light" 
                                               id="cardName">
                                    </div>
                                </div>
                            </div>

                            <!-- PayPal Message -->
                            <div id="paypalMessage" style="display: none;" class="alert alert-info mt-3">
                                You will be redirected to PayPal to complete your payment.
                            </div>

                            <!-- Cash Message -->
                            <div id="cashMessage" style="display: none;" class="alert alert-warning mt-3">
                                Pay when you receive the equipment. A $50 security deposit is required.
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-info">Terms and Conditions</a> and 
                                    <a href="#" class="text-info">Rental Agreement</a> *
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                Place Order & Pay
                            </button>
                            <a href="/cart" class="btn btn-outline-light">
                                ← Return to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadOrderSummary();
    setupFormListeners();
    
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDate').min = today;
    
    // Update end date min when start date changes
    document.getElementById('startDate').addEventListener('change', function() {
        document.getElementById('endDate').min = this.value;
    });
});

function loadOrderSummary() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const orderSummary = document.getElementById('orderSummary');
    
    if (cart.length === 0) {
        orderSummary.innerHTML = `
            <div class="alert alert-warning">
                <h6>Your cart is empty!</h6>
                <p class="mb-0">Add items to your cart before checkout.</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary">
            <div class="d-flex align-items-center">
                <img src="${item.image || 'https://via.placeholder.com/50'}" 
                     class="img-thumbnail me-3" style="width:50px; height:50px; object-fit:cover;" 
                     alt="${item.name}">
                <div>
                    <div class="fw-bold small">${item.name}</div>
                    <div class="text-muted small">Quantity: ${item.quantity}</div>
                </div>
            </div>
            <div class="fw-bold">$${itemTotal.toFixed(2)}</div>
        </div>
        `;
    });
    
    orderSummary.innerHTML = html;
    
    // Calculate totals
    const shipping = 10.00;
    const tax = subtotal * 0.10;
    const total = subtotal + shipping + tax;
    
    document.getElementById('orderSubtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('orderShipping').textContent = '$' + shipping.toFixed(2);
    document.getElementById('orderTax').textContent = '$' + tax.toFixed(2);
    document.getElementById('orderTotal').textContent = '$' + total.toFixed(2);
}

function setupFormListeners() {
    // Payment method toggle
    document.querySelectorAll('input[name="paymentMethod"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const method = this.value;
            
            // Hide all payment details
            document.getElementById('creditCardDetails').style.display = 'none';
            document.getElementById('paypalMessage').style.display = 'none';
            document.getElementById('cashMessage').style.display = 'none';
            
            // Show selected payment method details
            if (method === 'creditCard') {
                document.getElementById('creditCardDetails').style.display = 'block';
            } else if (method === 'paypal') {
                document.getElementById('paypalMessage').style.display = 'block';
            } else if (method === 'cash') {
                document.getElementById('cashMessage').style.display = 'block';
            }
        });
    });
    
    // Form submission
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate cart is not empty
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (cart.length === 0) {
            alert('Your cart is empty! Please add items before checkout.');
            return;
        }
        
        // Validate dates
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            alert('Please select rental dates.');
            return;
        }
        
        if (new Date(endDate) < new Date(startDate)) {
            alert('End date must be after start date.');
            return;
        }
        
        // Calculate rental days
        const days = Math.ceil((new Date(endDate) - new Date(startDate)) / (1000 * 60 * 60 * 24)) + 1;
        if (days < 1) {
            alert('Minimum rental period is 1 day.');
            return;
        }
        
        // Collect form data
        const formData = {
            customer: {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                state: document.getElementById('state').value,
                zipCode: document.getElementById('zipCode').value,
                country: document.getElementById('country').value
            },
            rental: {
                startDate: startDate,
                endDate: endDate,
                days: days
            },
            payment: {
                method: document.querySelector('input[name="paymentMethod"]:checked').value,
                cardNumber: document.getElementById('cardNumber')?.value || '',
                expiryDate: document.getElementById('expiryDate')?.value || '',
                cvv: document.getElementById('cvv')?.value || '',
                cardName: document.getElementById('cardName')?.value || ''
            },
            order: {
                items: cart,
                subtotal: parseFloat(document.getElementById('orderSubtotal').textContent.replace('$', '')),
                shipping: parseFloat(document.getElementById('orderShipping').textContent.replace('$', '')),
                tax: parseFloat(document.getElementById('orderTax').textContent.replace('$', '')),
                total: parseFloat(document.getElementById('orderTotal').textContent.replace('$', '')),
                orderId: 'ORD-' + Date.now().toString().slice(-8)
            }
        };
        
        // Show confirmation
        if (confirm(`Confirm order for $${formData.order.total.toFixed(2)}?\n\nOrder ID: ${formData.order.orderId}`)) {
            // In a real app, you would send this data to your server
            console.log('Order Data:', formData);
            
            // Save order to localStorage for confirmation page
            localStorage.setItem('lastOrder', JSON.stringify(formData));
            
            // Clear cart (optional)
            // localStorage.removeItem('cart');
            
            // Redirect to confirmation page
            window.location.href = '/checkout/confirm';
        }
    });
}

// Quick fill for testing (remove in production)
function fillTestData() {
    document.getElementById('firstName').value = 'John';
    document.getElementById('lastName').value = 'Doe';
    document.getElementById('email').value = 'john.doe@example.com';
    document.getElementById('phone').value = '+1 (555) 123-4567';
    document.getElementById('address').value = '123 Main St';
    document.getElementById('city').value = 'New York';
    document.getElementById('state').value = 'NY';
    document.getElementById('zipCode').value = '10001';
    document.getElementById('country').value = 'US';
    
    // Set dates (next week)
    const today = new Date();
    const nextWeek = new Date(today);
    nextWeek.setDate(today.getDate() + 7);
    
    document.getElementById('startDate').value = today.toISOString().split('T')[0];
    document.getElementById('endDate').value = nextWeek.toISOString().split('T')[0];
    
    document.getElementById('cardNumber').value = '4111111111111111';
    document.getElementById('expiryDate').value = '2026-12';
    document.getElementById('cvv').value = '123';
    document.getElementById('cardName').value = 'John Doe';
    document.getElementById('terms').checked = true;
}

// Add test button for development (remove in production)
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('checkoutForm');
    const testButton = document.createElement('button');
    testButton.type = 'button';
    testButton.className = 'btn btn-info btn-sm mt-3';
    testButton.textContent = 'Fill Test Data';
    testButton.onclick = fillTestData;
    form.appendChild(testButton);
});
</script>

<style>
.sticky-top {
    position: sticky;
    top: 20px;
}

.form-control:focus, .form-select:focus {
    background-color: #495057;
    border-color: #0dcaf0;
    box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25);
    color: #fff;
}

.form-control::placeholder {
    color: #adb5bd;
}

.card-header {
    background-color: rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid #495057;
}

/* Make sure selects have white text on dark background */
.form-select option {
    background-color: #343a40;
    color: #fff;
}
</style>
@endsection