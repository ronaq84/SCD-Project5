@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-dark text-light border-success">
                <div class="card-header bg-success">
                    <h3 class="mb-0 text-center">🎉 Order Confirmed!</h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">Thank You For Your Order!</h4>
                        <p class="text-muted">Your order has been placed successfully.</p>
                    </div>
                    
                    <div id="confirmationDetails" class="text-start mb-4">
                        <!-- Order details will be loaded here -->
                        <div class="text-center">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> What's Next?</h6>
                        <ul class="mb-0 ps-3">
                            <li>You will receive a confirmation email shortly</li>
                            <li>Your equipment will be prepared for pickup/delivery</li>
                            <li>Our team will contact you to confirm delivery details</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <a href="/" class="btn btn-outline-light">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                        <a href="/products" class="btn btn-success">
                            <i class="fas fa-camera"></i> Rent More Cameras
                        </a>
                        <button onclick="printOrder()" class="btn btn-outline-info">
                            <i class="fas fa-print"></i> Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadOrderConfirmation();
});

function loadOrderConfirmation() {
    const orderData = JSON.parse(localStorage.getItem('lastOrder')) || {};
    const container = document.getElementById('confirmationDetails');
    
    if (!orderData.order) {
        container.innerHTML = `
            <div class="alert alert-warning">
                <h6>No order found!</h6>
                <p class="mb-0">Please place an order first.</p>
            </div>
        `;
        return;
    }
    
    const { order, customer, rental, payment } = orderData;
    
    let itemsHtml = '';
    order.items.forEach(item => {
        itemsHtml += `
            <div class="d-flex justify-content-between border-bottom border-secondary pb-2 mb-2">
                <div>
                    <span class="fw-bold">${item.name}</span>
                    <span class="text-muted">(x${item.quantity})</span>
                </div>
                <div>$${(item.price * item.quantity).toFixed(2)}</div>
            </div>
        `;
    });
    
    container.innerHTML = `
        <div class="row">
            <div class="col-md-6 mb-4">
                <h5 class="border-bottom border-secondary pb-2">Order Details</h5>
                <p><strong>Order ID:</strong> ${order.orderId}</p>
                <p><strong>Order Date:</strong> ${new Date().toLocaleDateString()}</p>
                <p><strong>Rental Period:</strong> ${rental.days} days</p>
                <p><strong>Pickup Date:</strong> ${new Date(rental.startDate).toLocaleDateString()}</p>
                <p><strong>Return Date:</strong> ${new Date(rental.endDate).toLocaleDateString()}</p>
                <p><strong>Payment Method:</strong> ${payment.method === 'creditCard' ? 'Credit Card' : 
                                                     payment.method === 'paypal' ? 'PayPal' : 'Cash on Delivery'}</p>
            </div>
            
            <div class="col-md-6 mb-4">
                <h5 class="border-bottom border-secondary pb-2">Customer Details</h5>
                <p><strong>Name:</strong> ${customer.firstName} ${customer.lastName}</p>
                <p><strong>Email:</strong> ${customer.email}</p>
                <p><strong>Phone:</strong> ${customer.phone}</p>
                <p><strong>Address:</strong> ${customer.address}, ${customer.city}, ${customer.state} ${customer.zipCode}</p>
            </div>
        </div>
        
        <div class="mb-4">
            <h5 class="border-bottom border-secondary pb-2">Order Items</h5>
            ${itemsHtml}
        </div>
        
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>$${order.subtotal.toFixed(2)}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                    <span>$${order.shipping.toFixed(2)}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax:</span>
                    <span>$${order.tax.toFixed(2)}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 border-top border-light pt-2">
                    <span>Total:</span>
                    <span>$${order.total.toFixed(2)}</span>
                </div>
            </div>
        </div>
    `;
}

function printOrder() {
    window.print();
}
</script>

<style>
@media print {
    .navbar, .footer, button, a.btn {
        display: none !important;
    }
    
    body {
        background: white !important;
        color: black !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        background: white !important;
        color: black !important;
    }
    
    .card-header {
        background: #f8f9fa !important;
        color: black !important;
    }
    
    .text-success {
        color: #000 !important;
    }
}
</style>
@endsection