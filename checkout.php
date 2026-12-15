<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$totalPrice = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $qty = (int) ($item['quantity'] ?? 1);
        $price = (float) ($item['price'] ?? 0);
        $totalPrice += $price * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ទូទាត់ប្រាក់ - Checkout</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            padding: 40px 20px;
        }

        .checkout-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .back-home {
            display: inline-block;
            margin-bottom: 20px;
            color: #618281;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .back-home:hover {
            text-decoration: underline;
        }

        .checkout-container {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 30px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }

        .checkout-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        .checkout-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1e293b;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease;
        }

        .form-control:focus {
            border-color: #618281;
            box-shadow: 0 0 0 3px rgba(97, 130, 129, 0.15);
        }

        textarea.form-control {
            resize: vertical;
            height: 90px;
        }

        .order-item-list {
            max-height: 250px;
            overflow-y: auto;
            margin-bottom: 20px;
            padding-right: 5px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .order-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .order-item-info {
            flex: 1;
            min-width: 0;
        }

        .order-item-name {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-item-qty {
            font-size: 12px;
            color: #64748b;
        }

        .order-item-price {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #64748b;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            border-top: 1px dashed #cbd5e1;
            padding-top: 12px;
            margin-top: 12px;
        }

        .summary-row.total .value {
            color: #059669;
        }

        .btn-submit-order {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #618281;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.2s ease;
            margin-top: 20px;
            box-sizing: border-box;
        }

        .btn-submit-order:hover {
            background-color: #4e6a69;
        }


        /* Payment Method */
        .payment-title {
            margin-top: 28px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease;
            margin-bottom: 10px;
        }

        .payment-option:hover {
            border-color: #618281;
        }

        .payment-option:has(input:checked) {
            border-color: #618281;
            background-color: #f4f8f8;
        }

        .payment-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-icon {
            width: 30px;
            height: 24px;
            flex-shrink: 0;
        }

        .payment-label {
            flex: 1;
            font-size: 15px;
            font-weight: 500;
            color: #1e293b;
        }

        .payment-check {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #cbd5e1;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.2s ease;
        }

        .payment-option:has(input:checked) .payment-check {
            background-color: #618281;
        }

        .payment-check svg {
            width: 16px;
            height: 16px;
        }


        /* Card payment (demo) */
        .card-form {
            display: none;
            margin: 4px 0 10px;
            padding: 16px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
        }

        .card-form.show {
            display: block;
        }

        .card-form .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .card-demo-note {
            font-size: 12px;
            color: #92400e;
            background: #fef3c7;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 14px;
        }

        .card-brands {
            display: flex;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
        }

        .card-brands span {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 2px 6px;
            background: #fff;
        }

        /* Success Popup Modal Styling */
        .success-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .success-box {
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 20px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: scaleUp 0.3s ease-in-out;
        }

        @keyframes scaleUp {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-icon {
            width: 60px;
            height: 60px;
            background-color: #d1fae5;
            color: #059669;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 16px;
        }

        .success-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .success-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="checkout-wrapper">
    <a href="index.php" class="back-home">← ត្រឡប់ទៅទំព័រដើមវិញ</a>
    
    <div class="checkout-container">
       
        <div class="checkout-card">
            <h2 class="checkout-title">ព័ត៌មានដឹកជញ្ជូន (Shipping Details)</h2>
            <form id="checkout-form" onsubmit="handleCheckout(event)">
                <div class="form-group">
                    <label class="form-label">ឈ្មោះពេញ (Full Name)</label>
                    <input type="text" id="fullname" class="form-control" placeholder="បញ្ចូលឈ្មោះរបស់អ្នក" required>
                </div>

                <div class="form-group">
                    <label class="form-label">លេខទូរសព្ទ (Phone Number)</label>
                    <input type="tel" id="phone" class="form-control" placeholder="ឧ. 012 345 678" required>
                </div>

                <div class="form-group">
                    <label class="form-label">អាសយដ្ឋានដឹកជញ្ជូន (Delivery Address)</label>
                    <textarea id="address" class="form-control" placeholder="ផ្ទះលេខ, ផ្លូវ, សង្កាត់/ឃុំ, ខណ្ឌ/ស្រុក, រាជធានី/ខេត្ត" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">កំណត់ចំណាំ (Optional Notes)</label>
                    <textarea id="notes" class="form-control" placeholder="ចំណាំបន្ថែមដល់អ្នកដឹកជញ្ជូន..."></textarea>
                </div>
            </form>

            <h2 class="checkout-title payment-title">វិធីសាស្ត្រទូទាត់ប្រាក់ (Payment Method)</h2>
            <div class="payment-methods">
                <label class="payment-option">
                    <input type="radio" name="payment_method" form="checkout-form" value="cod" checked>
                    <svg class="payment-icon" viewBox="0 0 30 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="0" y="2" width="30" height="20" rx="4" fill="#618281"/>
                        <circle cx="15" cy="12" r="6" fill="#ffffff"/>
                        <text x="15" y="15.5" text-anchor="middle" font-size="9" font-weight="700" font-family="Inter, sans-serif" fill="#618281">$</text>
                        <circle cx="4.5" cy="6.5" r="1.2" fill="#ffffff"/>
                        <circle cx="25.5" cy="17.5" r="1.2" fill="#ffffff"/>
                    </svg>
                    <span class="payment-label">បង់ប្រាក់ពេលទទួលទំនិញ (Cash on Delivery)</span>
                    <span class="payment-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="5 12 10 17 19 7"></polyline></svg>
                    </span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" form="checkout-form" value="card">
                    <svg class="payment-icon" viewBox="0 0 30 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="0" y="2" width="30" height="20" rx="4" fill="#618281"/>
                        <rect x="0" y="6" width="30" height="4" fill="#ffffff" opacity="0.9"/>
                        <rect x="4" y="14" width="10" height="3" rx="1" fill="#ffffff"/>
                    </svg>
                    <span class="payment-label">បង់ប្រាក់តាមកាត (Pay with Card)</span>
                    <span class="card-brands"><span>VISA</span><span>MC</span></span>
                    <span class="payment-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="5 12 10 17 19 7"></polyline></svg>
                    </span>
                </label>

                <div class="card-form" id="cardForm">
                    <div class="card-demo-note">⚠️ Demo only: no real payment is made and card details are never sent anywhere.</div>
                    <div class="form-group">
                        <label class="form-label" for="cardName">ឈ្មោះលើកាត (Name on Card)</label>
                        <input type="text" id="cardName" class="form-control" autocomplete="cc-name" placeholder="NAME SURNAME">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cardNumber">លេខកាត (Card Number)</label>
                        <input type="text" id="cardNumber" class="form-control" inputmode="numeric" autocomplete="cc-number" maxlength="23" placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label class="form-label" for="cardExpiry">ផុតកំណត់ (MM/YY)</label>
                            <input type="text" id="cardExpiry" class="form-control" inputmode="numeric" autocomplete="cc-exp" maxlength="5" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cardCvv">CVV</label>
                            <input type="password" id="cardCvv" class="form-control" inputmode="numeric" autocomplete="cc-csc" maxlength="4" placeholder="•••">
                        </div>
                    </div>
                </div>
            </div>
        </div>

       
        <div class="checkout-card">
            <h2 class="checkout-title">សេចក្តីសង្ខេបទំនិញ (Order Summary)</h2>
            
            <div class="order-item-list">
                <?php if (empty($_SESSION['cart'])): ?>
                    <p style="text-align: center; color: #94a3b8; font-size: 13px;">គ្មានទំនិញក្នុងកន្ត្រកទេ</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <?php 
                            $qty = (int)($item['quantity'] ?? 1);
                            $price = (float)($item['price'] ?? 0);
                            $rawImage = $item['image'] ?? '';
                            
                           
                            if (!empty($rawImage)) {
                                if (strpos($rawImage, 'http') === 0) {
                                    $itemImage = $rawImage;
                                } else {
                                    $itemImage = './' . ltrim($rawImage, '/');
                                }
                            } else {
                                $itemImage = '';
                            }
                        ?>
                        <div class="order-item">
                            <img src="<?php echo htmlspecialchars($itemImage, ENT_QUOTES, 'UTF-8'); ?>" alt="Product">
                            <div class="order-item-info">
                                <div class="order-item-name"><?php echo htmlspecialchars($item['name'] ?? 'Product', ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="order-item-qty">ចំនួន: <?php echo $qty; ?> × $<?php echo number_format($price, 2); ?></div>
                            </div>
                            <div class="order-item-price">$<?php echo number_format($price * $qty, 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="summary-row">
                <span>តម្លៃផលិតផលសរុប</span>
                <span>$<?php echo number_format($totalPrice, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>សេវាដឹកជញ្ជូន</span>
                <span>ឥតគិតថ្លៃ (Free)</span>
            </div>
            <div class="summary-row">
                <span>វិធីសាស្ត្រទូទាត់</span>
                <span id="summaryPayment">Cash on Delivery</span>
            </div>
            <div class="summary-row total">
                <span>ទឹកប្រាក់ត្រូវបង់សរុប</span>
                <span class="value">$<?php echo number_format($totalPrice, 2); ?></span>
            </div>

            <button type="submit" form="checkout-form" class="btn-submit-order">
                បញ្ជាក់ការបញ្ជាទិញ (Confirm Order)
            </button>
        </div>
    </div>
</div>


<div class="success-modal" id="successModal">
    <div class="success-box">
        <div class="success-icon">✓</div>
        <div class="success-title">បញ្ជាទិញបានជោគជ័យ!</div>
        <div class="success-desc">អរគុណសម្រាប់ការបញ្ជាទិញទំនិញពីហាងយើងខ្ញុំ។ ហាងយើងខ្ញុំនឹងរៀបចំទំនិញជូនអ្នកប្រកបដោយទំនុកចិត្ត​ 🙏</div>
    </div>
</div>

<script>
    function getPaymentMethod() {
        const el = document.querySelector('input[name="payment_method"]:checked');
        return el ? el.value : 'cod';
    }

    function updatePaymentUI() {
        const method = getPaymentMethod();
        document.getElementById('cardForm').classList.toggle('show', method === 'card');
        document.getElementById('summaryPayment').textContent =
            method === 'card' ? 'Card (Demo)' : 'Cash on Delivery';
    }

    
    function luhnValid(num) {
        let sum = 0, alt = false;
        for (let i = num.length - 1; i >= 0; i--) {
            let d = parseInt(num[i], 10);
            if (alt) { d *= 2; if (d > 9) d -= 9; }
            sum += d;
            alt = !alt;
        }
        return sum % 10 === 0;
    }

    function validateCard() {
        const name = document.getElementById('cardName').value.trim();
        const number = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const expiry = document.getElementById('cardExpiry').value;
        const cvv = document.getElementById('cardCvv').value;

        if (!name) return 'សូមបញ្ចូលឈ្មោះលើកាត (Enter the name on the card)';
        if (!/^\d{13,19}$/.test(number) || !luhnValid(number)) return 'លេខកាតមិនត្រឹមត្រូវ (Invalid card number)';

        const m = expiry.match(/^(\d{2})\/(\d{2})$/);
        if (!m) return 'កាលបរិច្ឆេទផុតកំណត់មិនត្រឹមត្រូវ (Invalid expiry, use MM/YY)';
        const month = parseInt(m[1], 10), year = 2000 + parseInt(m[2], 10);
        const now = new Date();
        if (month < 1 || month > 12 || year < now.getFullYear() ||
            (year === now.getFullYear() && month < now.getMonth() + 1)) {
            return 'កាតបានផុតកំណត់ (Card expired)';
        }
        if (!/^\d{3,4}$/.test(cvv)) return 'CVV មិនត្រឹមត្រូវ (Invalid CVV)';
        return null;
    }

    document.querySelectorAll('input[name="payment_method"]').forEach(function (r) {
        r.addEventListener('change', updatePaymentUI);
    });

    document.getElementById('cardNumber').addEventListener('input', function (e) {
        const digits = e.target.value.replace(/\D/g, '').slice(0, 19);
        e.target.value = digits.replace(/(.{4})/g, '$1 ').trim();
    });

    document.getElementById('cardExpiry').addEventListener('input', function (e) {
        let d = e.target.value.replace(/\D/g, '').slice(0, 4);
        if (d.length >= 3) d = d.slice(0, 2) + '/' + d.slice(2);
        e.target.value = d;
    });

    document.getElementById('cardCvv').addEventListener('input', function (e) {
        e.target.value = e.target.value.replace(/\D/g, '').slice(0, 4);
    });

    function handleCheckout(event) {
        event.preventDefault(); 

        const name = document.getElementById('fullname').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();

        if(!name || !phone || !address) {
            alert('សូមបំពេញព័ត៌មានដឹកជញ្ជូនឱ្យបានគ្រប់គ្រាន់!');
            return;
        }

        if (getPaymentMethod() === 'card') {
            const cardError = validateCard();
            if (cardError) {
                alert(cardError);
                return;
            }
        }

        const modal = document.getElementById('successModal');
        if(modal) {
            modal.style.display = 'flex';
        }

     
        fetch('clear-cart.php', {
            method: 'POST'
        }).then(() => {
      
            setTimeout(() => {
                window.location.href = 'index.php'; // 
            }, 3000);
        });
    }
</script>

</body>
</html>



