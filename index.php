<?php
require_once 'functions.php';

// Handle Logout from Admin
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Handle OTP login
if (isset($_POST['otp_login'])) {
    $mobile = trim($_POST['mobile']);
    $otp = trim($_POST['otp']);
    
    // Verify against session and hardcoded admin number
    if ($mobile === '9943493218' && isset($_SESSION['otp']) && $_SESSION['otp'] === $otp && $_SESSION['otp_mobile'] === $mobile) {
        global $conn;
        // Fetch admin user
        $stmt = $conn->prepare("SELECT id, username, user_type FROM users WHERE user_type = 'admin' LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            header("Location: admin.php");
            exit;
        } else {
            $otp_error = "Admin account not found.";
        }
        // Clear OTP after use
        unset($_SESSION['otp']);
        unset($_SESSION['otp_mobile']);
    } else {
        $otp_error = "Incorrect Mobile Number or OTP.";
    }
}

$menuItems = getAllMenu();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Shawarma Hut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <div class="logo">BLACK SHAWARMA HUT</div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li class="cart-icon" id="cart-icon">
                        <a>🛒 Cart<span id="cart-count">0</span></a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="container">
            <h1>Experience the Gold Standard</h1>
            <p>Premium shawarmas crafted with authentic flavors and luxurious ingredients.</p>
            <a href="#menu" class="btn">Order Now</a>
        </div>
    </section>

    <section id="menu" class="menu-section container">
        <h2 class="section-title">Our Menu</h2>
        
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="chicken">Chicken</button>
            <button class="filter-btn" data-filter="beef">Beef</button>
            <button class="filter-btn" data-filter="vegan">Vegan</button>
        </div>

        <div class="menu-grid">
            <?php foreach($menuItems as $item): ?>
            <div class="menu-item" data-category="<?= htmlspecialchars($item['category']) ?>">
                <?php 
                    $imgUrl = !empty($item['image']) ? $item['image'] : 'images/default_shawarma.jpg'; 
                ?>
                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.src='https://via.placeholder.com/300x250/111111/D8AB4E?text=<?= urlencode($item['name']) ?>'">
                <div class="menu-item-content">
                    <h3 class="menu-item-title brand-font"><?= htmlspecialchars($item['name']) ?></h3>
                    <p class="menu-item-desc"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="menu-item-price">₹<?= number_format($item['price'], 2, '.', '') ?></div>
                    <button class="btn add-to-cart" data-id="<?= $item['id'] ?>" data-name="<?= htmlspecialchars($item['name']) ?>" data-price="<?= $item['price'] ?>">Add to Cart</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Cart Modal -->
    <div id="cart-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="brand-font">Your Cart</h2>
            <div id="cart-items">
                <!-- Cart items populate here -->
            </div>
            <div class="cart-total">
                Total: <span id="cart-total-amount">₹0.00</span>
            </div>
            <div style="margin-top:20px; text-align:right;">
                <button class="btn" id="buy-now-btn">Buy Now</button>
            </div>
        </div>
    </div>

    <!-- OTP Modal -->
    <div id="otp-modal" class="modal">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <span class="close-modal">&times;</span>
            <h2 class="brand-font" style="margin-bottom: 20px;">Admin Access</h2>
            
            <?php if(isset($otp_error)): ?>
                <div class="alert error" style="margin-bottom: 15px;"><?= htmlspecialchars($otp_error) ?></div>
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById('otp-modal').classList.add('active');
                    });
                </script>
            <?php endif; ?>

            <form method="POST" action="index.php" id="login-form-otp">
                <div class="form-group" style="text-align: left;">
                    <label>Mobile Number</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" id="admin-mobile" name="mobile" required placeholder="Enter 10-digit number" pattern="\d{10}" style="flex: 1;">
                        <button type="button" class="btn" id="send-otp-btn" style="padding: 10px; background: #333; color: var(--gold-primary);">Send OTP</button>
                    </div>
                </div>
                <div class="form-group" style="text-align: left; opacity: 0.5;" id="otp-group">
                    <label>6-Digit OTP</label>
                    <input type="text" id="admin-otp" name="otp" required placeholder="Enter OTP" pattern="\d{6}" maxlength="6" disabled>
                </div>
                <input type="hidden" name="otp_login" value="1">
                <button type="submit" class="btn" id="verify-otp-btn" style="width: 100%; opacity: 0.5;" disabled>Verify & Access</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="logo" style="margin-bottom: 20px;">BLACK SHAWARMA HUT</div>
            <p>Kanyakumari, Tamil Nadu <span style="cursor: pointer; opacity: 0.5; margin-left: 10px;" onclick="document.getElementById('otp-modal').classList.add('active');" title="Secret Admin Access">👁️</span></p>
            <div class="social-links">
                <a href="#">📱</a>
                <a href="#">📘</a>
                <a href="#">📸</a>
            </div>
            <p style="color: #666; font-size: 0.9rem;">&copy; <?= date('Y') ?> Black Shawarma Hut. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        const sendOtpBtn = document.getElementById('send-otp-btn');
        const mobileInput = document.getElementById('admin-mobile');
        const otpGroup = document.getElementById('otp-group');
        const otpInput = document.getElementById('admin-otp');
        const verifyBtn = document.getElementById('verify-otp-btn');

        // Reset button if mobile number changes
        mobileInput.addEventListener('input', function() {
            sendOtpBtn.textContent = "Send OTP";
            sendOtpBtn.disabled = false;
            sendOtpBtn.style.background = "#333";
            
            // Disable OTP fields if number is edited
            otpGroup.style.opacity = '0.5';
            otpInput.disabled = true;
            otpInput.value = '';
            verifyBtn.style.opacity = '0.5';
            verifyBtn.disabled = true;
        });

        sendOtpBtn.addEventListener('click', function() {
            const mobile = mobileInput.value.trim();
            
            if (!/^\d{10}$/.test(mobile)) {
                alert("Please enter a valid 10-digit mobile number.");
                return;
            }

            this.textContent = "Sending...";
            this.disabled = true;

            const formData = new FormData();
            formData.append('mobile', mobile);

            fetch('send_otp.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    this.textContent = "Sent ✓";
                    this.style.background = "#1b4d3e"; // Subtle green to show success
                    
                    // Enable OTP fields
                    otpGroup.style.opacity = '1';
                    otpInput.disabled = false;
                    verifyBtn.style.opacity = '1';
                    verifyBtn.disabled = false;
                    otpInput.focus();
                    
                    // Simulate an SMS arrival with a clear visual break
                    setTimeout(() => {
                        alert(`[NEW MESSAGE]\nFrom: Black Shawarma Hut\n\nYour secret Admin Access code is: ${data.demo_otp}\n\nPlease enter this in the modal to proceed.`);
                    }, 800);
                } else {
                    alert(data.message);
                    this.textContent = "Send OTP";
                    this.disabled = false;
                }
            })
            .catch(err => {
                console.error("Fetch Error:", err);
                alert("Connection error. Please check if your server is running.");
                this.textContent = "Send OTP";
                this.disabled = false;
            });
        });
    </script>
</body>
</html>
