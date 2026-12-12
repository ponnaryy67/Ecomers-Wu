<?php
$year = date("Y");

// ---- Edit these lists to match your shop ----
$socialLinks = [
    ['name' => 'Facebook', 'class' => 'facebook-icon', 'url' => '#'],
    ['name' => 'Instagram', 'class' => 'instagram-icon', 'url' => '#'],
    ['name' => 'TikTok', 'class' => 'tiktok-icon', 'url' => '#'],
    ['name' => 'Telegram', 'class' => 'telegram-icon', 'url' => '#'],
];

$paymentMethods = [
    ['label' => 'Cash on delivery', 'class' => 'pay-cod'],
    ['label' => 'ABA', 'class' => 'pay-aba'],
    ['label' => 'Wing', 'class' => 'pay-wing'],
    ['label' => 'ACLEDA', 'class' => 'pay-acleda'],
];

// ---- Newsletter form ----
$newsletterMsg = '';
$newsletterOk = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_submit'])) {
    $nEmail = trim($_POST['newsletter_email'] ?? '');
    if (!filter_var($nEmail, FILTER_VALIDATE_EMAIL)) {
        $newsletterMsg = 'Enter a valid email address.';
    } else {
        try {
            require_once __DIR__ . '/../config/db.php';
            $conn->prepare('INSERT IGNORE INTO subscribers (email) VALUES (?)')->execute([$nEmail]);
            $newsletterOk = true;
            $newsletterMsg = 'Thank you for subscribing!';
        } catch (Throwable $e) {
            $newsletterMsg = 'We could not subscribe you right now. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Width Footer</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        /* ---------------- FULL WIDTH FOOTER SECTION ---------------- */
        .footer {
            background-color: #63827d;
            color: #ffffff;
            padding: 50px 0 20px 0;
            width: 100%;
            overflow-x: hidden;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .footer-top {
            display: grid;
            grid-template-columns: repeat(3, 1fr) 1.5fr;
            gap: 40px;
            padding-bottom: 40px;
        }

        .footer-column {
            min-width: 0;
        }

        .footer-column h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #e0e0e0;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-column ul li a:hover {
            color: #ffffff;
        }

        /* Newsletter & Button Animation */
        .newsletter p {
            color: #e0e0e0;
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .subscribe-form {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .subscribe-form input[type="email"] {
            background-color: rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 12px;
            border-radius: 4px;
            color: #fff;
            outline: none;
            flex: 1;
            min-width: 0;
        }

        .subscribe-form input[type="email"]::placeholder {
            color: #ccc;
        }

        .subscribe-btn {
            background-color: #ffffff;
            color: #000000;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            flex-shrink: 0;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s;
        }

        .subscribe-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            background-color: #f0f0f0;
        }

        .subscribe-btn:active {
            transform: translateY(-1px);
        }

        .privacy-text {
            font-size: 11px !important;
            color: #ccc !important;
        }

        .privacy-text a {
            color: #fff;
            text-decoration: underline;
        }

        /* ---------------- SOCIAL ICONS ANIMATION ---------------- */
        .footer-middle {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .social-icons {
            display: flex;
            gap: 20px;
        }

        .social-icons a {
            color: #ffffff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-icons a svg {
            width: 24px;
            height: 24px;
        }

        .social-icons a:hover {
            animation: bounceShake 0.5s ease infinite alternate;
        }

        .social-icons a.facebook-icon:hover {
            color: #1877f2;
        }

        .social-icons a.instagram-icon:hover {
            color: #ff5e9c;
        }

        .social-icons a.tiktok-icon:hover {
            color: #000000;
        }

        .social-icons a.telegram-icon:hover {
            color: #2aabee;
        }

        @keyframes bounceShake {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-6px) rotate(-8deg);
            }

            100% {
                transform: translateY(-6px) rotate(8deg);
            }
        }

        /* ---------------- PAYMENT METHODS & BANK COLORS ---------------- */
        .payment-methods {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .payment-card {
            padding: 5px 11px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 30px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            user-select: none;
        }

        .payment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Cash on delivery */
        .pay-cod {
            background-color: #ffffff;
            color: #1f2937;
        }

        /* ABA Bank */
        .pay-aba {
            background-color: #005b82;
            color: #ffffff;
            border-bottom: 3px solid #e31837;
        }

        /* Wing Bank */
        .pay-wing {
            background-color: #a6ce39;
            color: #14261c;
        }

        /* ACLEDA Bank */
        .pay-acleda {
            background-color: #153c7a;
            color: #ffffff;
            border-bottom: 3px solid #f2b705;
        }

        .footer-bottom {
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #dddddd;
        }

        /* ---------------- NEWSLETTER MESSAGE (SUCCESS / ERROR) ---------------- */
        .newsletter .newsletter-msg {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 10px 12px;
            border-radius: 4px;
            animation: msgFadeIn 0.4s ease;
        }

        /* Success: green */
        .newsletter .newsletter-msg:not(.error) {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .newsletter .newsletter-msg:not(.error)::before {
            content: "✓";
            font-size: 16px;
        }

        /* Error: red */
        .newsletter .newsletter-msg.error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .newsletter .newsletter-msg.error::before {
            content: "!";
            font-size: 16px;
        }

        @keyframes msgFadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .footer {
                padding: 36px 0 18px 0;
            }

            .footer-container {
                padding: 0 20px;
            }

            .footer-top {
                grid-template-columns: 1fr;
                gap: 24px;
                padding-bottom: 28px;
            }

            .subscribe-form {
                flex-wrap: wrap;
            }

            .subscribe-form input[type="email"] {
                width: 100%;
                flex: none;
            }

            .subscribe-btn {
                width: 100%;
            }

            .footer-middle {
                flex-direction: column;
                gap: 18px;
                padding: 18px 0;
            }

            .payment-methods {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- FULL WIDTH FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-column">
                    <h3>About</h3>
                    <ul>
                        <li><a href="index.php?page=about">About Us</a></li>
                        <li><a href="index.php?page=contact">Contact Us</a></li>
                        <li><a href="index.php?page=help#shipping">Shipping and Delivery</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Shop</h3>
                    <ul>
                        <li><a href="index.php?page=women">Women</a></li>
                        <li><a href="index.php?page=men">Men</a></li>
                        <li><a href="index.php?page=bags">Bags</a></li>
                        <li><a href="index.php?page=shoes">Shoes</a></li>
                        <li><a href="index.php?page=caps">Caps</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Help</h3>
                    <ul>
                        <li><a href="index.php?page=help#faq">FAQs</a></li>
                        <li><a href="index.php?page=help#shipping">Shipping and Returns</a></li>
                        <li><a href="index.php?page=help#privacy">Privacy Policy</a></li>
                        <li><a href="index.php?page=help#terms">Terms and Conditions</a></li>
                    </ul>
                </div>

                <div class="footer-column newsletter" id="newsletter">
                    <h3>Newsletter</h3>
                    <p>Get news about new arrivals and special offers in your inbox.</p>
                    <div id="newsletter-msg-box" aria-live="polite">
                        <?php if ($newsletterMsg): ?>
                            <p class="newsletter-msg <?= $newsletterOk ? '' : 'error' ?>" role="status">
                                <?= htmlspecialchars($newsletterMsg) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <form action="#newsletter" method="POST" class="subscribe-form">
                        <input type="email" name="newsletter_email" placeholder="Email" required>
                        <button type="submit" name="newsletter_submit" class="subscribe-btn">Subscribe</button>
                    </form>
                    <p class="privacy-text">
                        By subscribing you agree to our <a href="index.php?page=help#privacy">Privacy Policy</a>.
                    </p>
                </div>
            </div>

            <div class="footer-middle">
                <div class="social-icons">
                    <!-- Facebook -->
                    <a href="<?= htmlspecialchars($socialLinks[0]['url']) ?>"
                        class="<?= htmlspecialchars($socialLinks[0]['class']) ?>" aria-label="Facebook" title="Facebook"
                        <?= $socialLinks[0]['url'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                        </svg>
                    </a>

                    <!-- Instagram -->
                    <a href="<?= htmlspecialchars($socialLinks[1]['url']) ?>"
                        class="<?= htmlspecialchars($socialLinks[1]['class']) ?>" aria-label="Instagram"
                        title="Instagram" <?= $socialLinks[1]['url'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>

                    <!-- TikTok -->
                    <a href="<?= htmlspecialchars($socialLinks[2]['url']) ?>"
                        class="<?= htmlspecialchars($socialLinks[2]['class']) ?>" aria-label="TikTok" title="TikTok"
                        <?= $socialLinks[2]['url'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                        </svg>
                    </a>

                    <!-- Telegram -->
                    <a href="<?= htmlspecialchars($socialLinks[3]['url']) ?>"
                        class="<?= htmlspecialchars($socialLinks[3]['class']) ?>" aria-label="Telegram" title="Telegram"
                        <?= $socialLinks[3]['url'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                    </a>
                </div>

                <div class="payment-methods">
                    <?php foreach ($paymentMethods as $method): ?>
                        <span class="payment-card <?= htmlspecialchars($method['class']) ?>">
                            <?= htmlspecialchars($method['label']) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= $year ?> Fashion Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Newsletter: submit in the background so the page does not reload or jump -->
    <script>
        (function () {
            var form = document.querySelector('#newsletter .subscribe-form');
            var box = document.getElementById('newsletter-msg-box');
            if (!form || !box || !window.fetch || !window.DOMParser) return;

            function showMsg(text, ok) {
                var p = document.createElement('p');
                p.className = 'newsletter-msg' + (ok ? '' : ' error');
                p.setAttribute('role', 'status');
                p.textContent = text;
                box.innerHTML = '';
                box.appendChild(p);
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                var btn = form.querySelector('.subscribe-btn');
                var oldText = btn.textContent;
                var data = new FormData(form);
                data.append('newsletter_submit', '1');

                btn.disabled = true;
                btn.textContent = 'Sending...';

                fetch(window.location.href.split('#')[0], {
                    method: 'POST',
                    body: data,
                    credentials: 'same-origin'
                })
                    .then(function (res) { return res.text(); })
                    .then(function (html) {
                        // Read the message the PHP code produced from the returned page
                        var doc = new DOMParser().parseFromString(html, 'text/html');
                        var msg = doc.querySelector('#newsletter-msg-box .newsletter-msg');
                        if (!msg) throw new Error('No message returned');

                        var ok = !msg.classList.contains('error');
                        showMsg(msg.textContent.trim(), ok);
                        if (ok) form.reset();
                    })
                    .catch(function () {
                        showMsg('We could not subscribe you right now. Please try again later.', false);
                    })
                    .then(function () {
                        btn.disabled = false;
                        btn.textContent = oldText;
                    });
            });
        })();
    </script>

</body>

</html>