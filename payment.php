<?php
require_once 'functions.php';
// If user is not logged in, optionally redirect them to login page?
// For demo purposes, we will allow to see payment page, but a real app might restrict this.
// if(!isLoggedIn()){ header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Black Shawarma Hut</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }
        .payment-summary {
            flex: 1;
            background: var(--bg-dark);
            padding: 25px;
            border-radius: 12px;
            border: 2px solid var(--gold-dark);
            min-width: 300px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .payment-form-section {
            flex: 2;
            background: var(--bg-dark);
            padding: 25px;
            border-radius: 12px;
            border: 2px solid var(--gold-dark);
            min-width: 300px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--gold-primary);
            margin-top: 20px;
        }
        .payment-method-options {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        .method-label {
            flex: 1;
            padding: 15px;
            border: 1px solid #333;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }
        .method-label:hover, .method-label.active {
            border-color: var(--gold-primary);
            background: rgba(216, 171, 78, 0.1);
        }
        .method-label input {
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">BLACK SHAWARMA HUT</a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#menu">Menu</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container" style="min-height: 70vh;">
        <h1 class="brand-font" style="text-align: center; margin-top: 20px;">Secure Checkout</h1>
        
        <div class="payment-container">
            <!-- Order Summary -->
            <div class="payment-summary">
                <h2 class="brand-font" style="margin-bottom: 20px; color: var(--gold-primary);">Order Summary</h2>
                <div id="checkout-items">
                    <!-- Javascript will populate this from cart -->
                    <p style="color: #888;">Loading cart items...</p>
                </div>
                <div class="summary-total">
                    <span>Total Amount:</span>
                    <span id="checkout-total">₹0.00</span>
                </div>
            </div>

            <!-- Payment Details Form -->
            <div class="payment-form-section">
                <h2 class="brand-font" style="margin-bottom: 20px;">Payment Details</h2>
                
                <h3 style="margin-bottom: 15px; font-size: 1rem; color: #ccc;">Select Payment Method</h3>
                <div class="payment-method-options">
                    <label class="method-label active" onclick="selectMethod(this, 'card')">
                        <input type="radio" name="payment_method" value="card" checked>
                        💳 Credit/Debit Card
                    </label>
                    <label class="method-label" onclick="selectMethod(this, 'upi')">
                        <input type="radio" name="payment_method" value="upi">
                        📱 UPI
                    </label>
                    <label class="method-label" onclick="selectMethod(this, 'cod')">
                        <input type="radio" name="payment_method" value="cod">
                        💵 Cash on Delivery
                    </label>
                </div>

                <form id="payment-form" action="" method="POST" onsubmit="processPayment(event)">
                    <div id="card-details">
                        <div class="form-group">
                            <label>Cardholder Name</label>
                            <input type="text" id="card_name" required placeholder="John Doe">
                        </div>
                        <div class="form-group">
                            <label>Card Number</label>
                            <input type="text" id="card_number" required placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <div class="form-group" style="flex: 1;">
                                <label>Expiry Date</label>
                                <input type="text" id="card_exp" required placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>CVV</label>
                                <input type="password" id="card_cvv" required placeholder="XXX" maxlength="4">
                            </div>
                        </div>
                    </div>

                    <div id="upi-details" style="display: none;">
                        <div class="form-group">
                            <label>UPI ID</label>
                            <input type="text" id="upi_id" placeholder="username@bank">
                        </div>
                        <p style="color: #888; font-size: 0.9rem;">You will receive a payment request on your UPI app.</p>
                    </div>

                    <div id="cod-details" style="display: none;">
                        <p style="color: #888; font-size: 0.9rem;">Please keep the exact change ready.</p>
                    </div>

                    <div class="form-group" style="margin-top: 20px;">
                        <label>Delivery Address</label>
                        <textarea rows="3" required placeholder="Enter your full delivery address" style="width: 100%; padding: 10px; background: #222; border: 1px solid #444; color: #fff; border-radius: 5px;"></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem; margin-top: 10px;" id="pay-btn">Pay ₹0.00</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="container" style="text-align: center; margin-top: 40px; padding-bottom: 40px;">
            <p style="color: #666; font-size: 0.9rem;">&copy; <?= date('Y') ?> Black Shawarma Hut. Secure Checkout.</p>
        </div>
    </footer>

    <script>
        // Load cart items from localStorage (assumingscript.js saves cart to localStorage or we fallback)
        // Since original script.js doesn't use localStorage, we grab from session storage if we can, or we simulate.
        // Wait, the existing script.js uses an array memory. We need to update script.js to save to localStorage.
        // Let's assume script.js might not save it, but we can fix script.js to save to localStorage if it doesn't.
        
        let cartStr = localStorage.getItem('shawarma_cart');
        let cartItems = cartStr ? JSON.parse(cartStr) : [];
        
        const checkoutItemsContainer = document.getElementById('checkout-items');
        const checkoutTotalElem = document.getElementById('checkout-total');
        const payBtnElem = document.getElementById('pay-btn');
        let total = 0;

        if (cartItems.length === 0) {
            checkoutItemsContainer.innerHTML = '<p style="color: #888;">Your cart is empty.</p>';
        } else {
            checkoutItemsContainer.innerHTML = '';
            cartItems.forEach(item => {
                total += (item.price * item.quantity);
                checkoutItemsContainer.innerHTML += `
                    <div class="summary-item">
                        <span>${item.name} x${item.quantity}</span>
                        <span>₹${(item.price * item.quantity).toFixed(2)}</span>
                    </div>
                `;
            });
            checkoutTotalElem.textContent = '₹' + total.toFixed(2);
            payBtnElem.textContent = 'Pay ₹' + total.toFixed(2);
        }

        function selectMethod(element, method) {
            // Remove active class from all
            document.querySelectorAll('.method-label').forEach(el => el.classList.remove('active'));
            element.classList.add('active');

            // Hide all detail sections
            document.getElementById('card-details').style.display = 'none';
            document.getElementById('upi-details').style.display = 'none';
            document.getElementById('cod-details').style.display = 'none';

            // Reset required attributes
            document.getElementById('card_name').required = false;
            document.getElementById('card_number').required = false;
            document.getElementById('card_exp').required = false;
            document.getElementById('card_cvv').required = false;
            document.getElementById('upi_id').required = false;

            if (method === 'card') {
                document.getElementById('card-details').style.display = 'block';
                document.getElementById('card_name').required = true;
                document.getElementById('card_number').required = true;
                document.getElementById('card_exp').required = true;
                document.getElementById('card_cvv').required = true;
                payBtnElem.textContent = 'Pay ₹' + total.toFixed(2);
            } else if (method === 'upi') {
                document.getElementById('upi-details').style.display = 'block';
                document.getElementById('upi_id').required = true;
                payBtnElem.textContent = 'Pay ₹' + total.toFixed(2);
            } else if (method === 'cod') {
                document.getElementById('cod-details').style.display = 'block';
                payBtnElem.textContent = 'Place Order';
            }
        }

        function processPayment(e) {
            e.preventDefault();
            if(cartItems.length === 0) {
                alert("Your cart is empty! Please add items before checking out.");
                window.location.href = 'index.php';
                return;
            }
            
            payBtnElem.textContent = 'Processing...';
            payBtnElem.style.opacity = '0.7';

            // Simulate payment processing
            setTimeout(() => {
                alert("Payment successful! Your delicious shawarma is on its way.");
                localStorage.removeItem('shawarma_cart'); // Clear cart
                window.location.href = 'index.php'; // Redirect back home
            }, 2000);
        }
    </script>
</body>
</html>
