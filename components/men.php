<?php

$shopByCategory = [
    [
        'id' => 17,
        'price' => 20.95,
        'title' => "Black Tee & Light Baggy Jeans",
        'image' => "images/boy6.jpg",
        'images' => [
            "images/boy6.jpg",
            "images/boy7.jpg",
            "images/boy8.jpg",
            "images/boy9.jpg",
            "images/boy10.jpg"
        ]
    ],
    [
        'id' => 18,
        'price' => 22.95,
        'title' => "Cream Hoodie & Baggy Denim",
        'image' => "images/hoodie9.jpg",
        'images' => [
            "images/hoodie6.jpg",
            "images/hoodie7.jpg",
            "images/hoodie8.jpg",
            "images/hoodie9.jpg",
            "images/hoodie10.jpg"
        ]
    ],
    [
        'id' => 19,
        'price' => 21.95,
        'title' => "Black Tee & Wide Beige Trousers",
        'image' => "images/boy11.jpg",
        'images' => [
            "images/boy11.jpg",
            "images/boy12.jpg",
            "images/boy13.jpg",
            "images/boy14.jpg",
            "images/boy15.jpg"
        ]
    ],
    [
        'id' => 20,
        'price' => 22.95,
        'title' => "Grey Tee & Patterned Baggy Pants",
        'image' => "images/boy16.jpg",
        'images' => [
            "images/boy16.jpg",
            "images/boy17.jpg",
            "images/boy18.jpg",
            "images/boy19.jpg",
            "images/boy20.jpg"
        ]
    ],
];

$newArrivals = [
    [
        'id' => 21,
        'price' => 20.95,
        'title' => "White Graphic T-Shirt",
        'image' => "images/boy21.jpg",
        'images' => [
            "images/boy21.jpg",
            "images/boy22.jpg",
            "images/boy23.jpg",
            "images/boy24.jpg",
            "images/boy25.jpg"
        ]
    ],
    [
        'id' => 22,
        'price' => 21.95,
        'title' => "Black Long-Sleeve Graphic Top",
        'image' => "images/boy26.jpg",
        'images' => [
            "images/boy26.jpg",
            "images/boy27.jpg",
            "images/boy28.jpg",
            "images/boy29.jpg",
            "images/boy30.jpg"
        ]
    ],
    [
        'id' => 23,
        'price' => 30.95,
        'title' => "Dark Denim Jacket & Jeans Set",
        'image' => "images/boy41.jpg",
        'images' => [
            "images/boy41.jpg",
            "images/boy42.jpg",
            "images/boy43.jpg",
            "images/boy44.jpg",
            "images/boy45.jpg"
        ]
    ],
    [
        'id' => 24,
        'price' => 24.95,
        'title' => "Black Tee & Black Cargo Pants",
        'image' => "images/boy46.jpg",
        'images' => [
            "images/boy46.jpg",
            "images/boy47.jpg",
            "images/boy48.jpg",
            "images/boy49.jpg",
            "images/boy50.jpg"
        ]
    ],
];

$bestSellers = [
    [
        'id' => 25,
        'price' => 9.95,
        'title' => "Black Stüssy Graphic T-Shirt",
        'image' => "images/boy31.jpg",
        'images' => [
            "images/boy31.jpg",
            "images/boy32.jpg",
            "images/boy33.jpg",
            "images/boy34.jpg",
            "images/boy35.jpg"
        ]
    ],
    [
        'id' => 26,
        'price' => 9.95,
        'title' => "White Graphic T-Shirt",
        'image' => "images/boy39.jpg",
        'images' => [
            "images/boy39.jpg",
            "images/boy36.jpg",
            "images/boy38.jpg",
            "images/boy39.jpg",
            "images/boy37.jpg"
        ]
    ],
    [
        'id' => 27,
        'price' => 8.95,
        'title' => "Dark Indigo Baggy Jeans",
        'image' => "images/jean8.jpg",
        'images' => [
            "images/jean8.jpg",
            "images/jean6.jpg",
            "images/jean7.jpg",
            "images/jean5.jpg",
            "images/jean9.jpg"
        ]
    ],
    [
        'id' => 28,
        'price' => 10.95,
        'title' => "Black Contrast-Stitch Denim Shorts",
        'image' => "images/short-jean6.jpg",
        'images' => [
            "images/short-jean6.jpg",
            "images/short-jean7.jpg",
            "images/short-jean8.jpg",
            "images/short-jean9.jpg",
            "images/short-jean10.jpg"
        ]
    ],
];

$featuredProducts = [
    [
        'id' => 13,
        'price' => 8.95,
        'title' => "Los Angeles Oversized Tee",
        'image' => "images/shirt-men1.jpg",
        'images' => [
            "images/shirt-men1.jpg",
            "images/shirt-men2.jpg",
            "images/shirt-men3.jpg",
            "images/shirt-men4.jpg",
            "images/shirt-men5.jpg"
        ]
    ],
    [
        'id' => 14,
        'price' => 11.85,
        'title' => "Blue Plaid Short-Sleeve Button-Up Shirt",
        'image' => "images/shirt-men6.jpg",
        'images' => [
            "images/shirt-men6.jpg",
            "images/shirt-men7.jpg",
            "images/shirt-men8.jpg",
            "images/shirt-men9.jpg",
            "images/shirt-men10.jpg"
        ]
    ],
    [
        'id' => 15,
        'price' => 10.95,
        'title' => "Black Wide-Leg Baggy Jeans",
        'image' => "images/jean-boy2.jpg",
        'images' => [
            "images/jean-boy2.jpg",
            "images/jean-boy3.jpg",
            "images/jean-boy4.jpg",
            "images/jean-boy5.jpg",
            "images/jean-boy1.jpg"
        ]
    ],
    [
        'id' => 16,
        'price' => 12.95,
        'title' => "Olive Green Cargo Shorts",
        'image' => "images/jean-boy7.jpg",
        'images' => [
            "images/jean-boy7.jpg",
            "images/jean-boy6.jpg",
            "images/jean-boy8.jpg",
            "images/jean-boy9.jpg",
            "images/jean-boy10.jpg"
        ]
    ],
];


function renderSection($id, $title, $products = [])
{
    $products = is_array($products) ? array_slice($products, 0, 4) : [];
    ?>
    <section id="<?php echo $id; ?>" class="section-container">
        <h2 class="section-title">
            <?php echo $title; ?> <span class="sparkle-icon">✨</span>
        </h2>

        <div class="slider-wrapper">
            <div class="slider-overflow">
                <div id="slider-track-<?php echo $id; ?>" class="slider-track">
                    <?php foreach ($products as $idx => $product): ?>
                        <?php $isFav = isset($_SESSION['wishlist'][$product['id']]) ? 'active' : ''; ?>
                        <div class="product-card-wrapper">
                            <div class="product-card">
                                <div class="product-image-container"
                                    onclick="viewProductDetail(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                    <img src="<?php echo $product['image']; ?>"
                                        alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image" />
                                </div>
                                <div class="product-details">
                                    <div class="product-header">
                                        <span class="product-price">US
                                            $<?php echo number_format($product['price'], 2); ?></span>
                                        <button class="wishlist-btn <?php echo $isFav; ?>" onclick="toggleWishlist(this, <?php echo htmlspecialchars(json_encode([
                                               'id' => $product['id'] ?? '',
                                               'title' => $product['title'] ?? '',
                                               'price' => $product['price'] ?? 0,
                                               'image' => $product['image'] ?? ''
                                           ]), ENT_QUOTES, 'UTF-8'); ?>)" aria-label="Wishlist">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" class="heart-icon">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 8.25c0-2.485-2.099-4.575-4.688-4.575-1.688 0-3.153.86-4.012 2.149-.859-1.289-2.324-2.149-4.012-2.149C5.7 3.675 3.6 5.765 3.6 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="product-title"
                                        onclick="viewProductDetail(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                        <?php echo htmlspecialchars($product['title']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>

<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details Page</title>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: inherit;
        }

        body {
            background-color: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .catalog-container {
            width: 92%;
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 110px;
            padding-bottom: 60px;
        }

        .section-container {
            margin-bottom: 40px;
        }

        .section-container:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 1.6rem;
            font-weight: 900;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sparkle-icon {
            font-size: 1.2rem;
        }

        .slider-track {
            display: flex;
            gap: 20px;
            width: 100%;
        }

        .product-card-wrapper {
            width: calc(25% - 15px);
            flex-shrink: 0;
        }

        .product-card {
            background: #f4f5f7;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-image-container {
            width: 100%;
            height: 480px;
            overflow: hidden;
            cursor: pointer;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            display: block;
            transition: transform 0.4s ease-in-out;
            will-change: transform;
        }

        .product-image-container:hover .product-image {
            transform: scale(1.05);
        }

        .product-details {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: #f4f5f7;
        }

        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-weight: 800;
            font-size: 1.05rem;
            color: #0d121c;
        }

        .product-title {
            cursor: pointer;
            font-weight: 500;
            font-size: 0.88rem;
            color: #4b5563;
            line-height: 1.3;
        }

        .wishlist-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8c96a6;
        }

        .heart-icon {
            width: 20px;
            height: 20px;
            transition: color 0.2s ease, fill 0.2s ease;
        }

        .wishlist-btn.active .heart-icon {
            color: #ef4444;
            fill: #ef4444;
        }

        #detailPage {
            display: none;
            width: 92%;
            max-width: 1200px;
            margin: 40px auto;
            padding-top: 10px;
        }

        #detailPage.active {
            display: grid !important;
            grid-template-columns: auto auto 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 850px) {
            #detailPage.active {
                grid-template-columns: 1fr;
            }
        }

        /* Mobile / Extension Responsive (< 768px) */
        @media (max-width: 767px) {
            .catalog-container {
                width: 95%;
                padding-top: 14px;
                padding-bottom: 45px;
            }

            .section-container {
                margin-bottom: 32px;
            }

            .section-title {
                font-size: 1.25rem;
                margin-bottom: 12px;
                margin-top: 0;
            }

            .slider-track {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
                width: 100%;
            }

            .product-card-wrapper {
                width: 100%;
                min-width: 0;
                flex-shrink: 1;
            }

            .product-image-container {
                height: 255px;
            }

            .product-image {
                object-position: top;
                transform: scale(1.12);
                transform-origin: top center;
            }

            .product-image-container:hover .product-image {
                transform: scale(1.16);
            }

            .product-details {
                padding: 10px;
                gap: 4px;
            }

            .product-price {
                font-size: 0.92rem;
            }

            .product-title {
                font-size: 0.78rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            #detailPage.active {
                width: 95%;
                margin: 20px auto;
                gap: 16px;
            }

            .thumbnails-list {
                flex-direction: row !important;
                flex-wrap: wrap;
                gap: 8px;
            }

            .thumb-img {
                width: 56px;
                height: 68px;
                object-fit: cover;
                object-position: top;
            }

            .main-image-sec {
                max-width: 100%;
                padding: 10px;
                overflow: hidden;
            }

            .main-image-sec img {
                width: 100%;
                height: 320px !important;
                object-fit: cover;
                object-position: top;
            }

            .product-info-sec {
                padding: 0;
                gap: 12px;
            }

            .current-price {
                font-size: 1.35rem;
            }

            .old-price {
                font-size: 1rem;
            }

            .product-name-title {
                font-size: 1.05rem;
                line-height: 1.35;
            }
        }

        .thumbnails-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .thumb-img {
            width: 75px;
            height: 90px;
            object-fit: cover;
            object-position: top;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
            background-color: #f3f4f6;
            transition: all 0.2s ease;
        }

        .thumb-img.active {
            border-color: #000000;
        }

        .main-image-sec {
            background-color: #f9fafb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            width: 100%;
            max-width: 450px;
        }

        .main-image-sec img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            object-position: top;
            border-radius: 6px;
        }

        .product-info-sec {
            padding: 0 10px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .price-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .current-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ef4444;
        }

        .old-price {
            font-size: 1.1rem;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .product-name-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
        }

        .option-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .option-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #4b5563;
        }

        .color-options {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .color-box {
            width: 28px;
            height: 28px;
            border-radius: 4px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .color-box:hover {
            transform: scale(1.15);
        }

        .color-box.active {
            border-color: #000000;
            transform: scale(1.1);
        }

        .size-options {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .size-btn {
            padding: 8px 16px;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .size-btn:hover {
            background-color: #e5e7eb;
        }

        .size-btn.active {
            background-color: #374151;
            color: #ffffff;
            border-color: #374151;
            font-weight: 600;
        }

        .qty-controls-row {
            display: flex;
            align-items: center;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            width: fit-content;
            overflow: hidden;
            background-color: #f9fafb;
        }

        .qty-btn-action {
            padding: 6px 16px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: bold;
        }

        .qty-display-val {
            padding: 6px 16px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .btn-add-cart-full {
            width: 100%;
            background-color: #6B8A85;
            color: #ffffff;
            font-weight: 600;
            padding: 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            margin-top: 10px;
        }

        .btn-add-cart-full:hover {
            background-color: #41796f;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            background: none;
            border: none;
            color: #4b5563;
            font-weight: 600;
            cursor: pointer;
        }

        .wishlist-btn.active .heart-icon {
            fill: #ef4444;
            color: #ef4444;
        }
    </style>
</head>

<body>

    <?php if (file_exists('../Layout/Header.php'))
        include '../Layout/Header.php'; ?>

    <!-- Catalog Page Container (បង្ហាញត្រឹមតែ 3 Rows) -->
    <div id="catalogPage" class="catalog-container">
        <?php renderSection('women', 'Shop by Category', $shopByCategory); ?>
        <?php renderSection('man', 'New Arrivals', $newArrivals); ?>
        <?php renderSection('bags', 'Best Sellers', $bestSellers); ?>
        <?php renderSection('featured', 'Featured Products', $featuredProducts); ?>
    </div>

    <!-- Product Detail Page Layout -->
    <div id="detailPage" class="detail-view-container">
        <div>
            <button class="back-btn" onclick="backToCatalog()">← back</button>
            <div id="thumbnailsContainer" class="thumbnails-list"></div>
        </div>

        <div class="main-image-sec">
            <img id="detailMainImg" src="" alt="Product Detail">
        </div>

        <div class="product-info-sec">
            <div class="price-row">
                <span id="detailPrice" class="current-price"></span>
                <span class="old-price">$29.99</span>
            </div>

            <h2 id="detailTitle" class="product-name-title"></h2>

            <div class="option-group">
                <span class="option-label">Select Colors</span>
                <div class="color-options">
                    <div class="color-box" style="background-color: #000000;" onclick="selectColor(this)"></div>
                    <div class="color-box" style="background-color: #ef4444;" onclick="selectColor(this)"></div>
                    <div class="color-box" style="background-color: #6b7280;" onclick="selectColor(this)"></div>
                    <div class="color-box" style="background-color: #3b82f6;" onclick="selectColor(this)"></div>
                </div>
            </div>

            <div class="option-group">
                <span class="option-label">Size</span>
                <div class="size-options">
                    <button class="size-btn" onclick="selectSize(this)">S</button>
                    <button class="size-btn" onclick="selectSize(this)">M</button>
                    <button class="size-btn" onclick="selectSize(this)">L</button>
                    <button class="size-btn" onclick="selectSize(this)">XL</button>
                    <button class="size-btn" onclick="selectSize(this)">XXL</button>
                </div>
            </div>

            <div class="option-group">
                <span class="option-label">Quantity</span>
                <div class="qty-controls-row">
                    <button class="qty-btn-action" onclick="updateQty(-1)">-</button>
                    <span id="detailQty" class="qty-display-val">1</span>
                    <button class="qty-btn-action" onclick="updateQty(1)">+</button>
                </div>
            </div>

            <button class="btn-add-cart-full" onclick="addToCart()">Add To Cart</button>
        </div>
    </div>

    <script>
        let currentProduct = null;
        let qty = 1;
        let selectedColor = '';
        let selectedSize = '';
        let hiddenByDetail = [];
        let savedScrollY = 0;

        async function toggleWishlist(buttonElement, product) {
            if (!product || product.id == null || product.id === '') {
                console.error('Product ID is missing.');
                return;
            }

            const isActive = buttonElement.classList.contains('active');

            const formData = new FormData();
            formData.append('action', isActive ? 'remove' : 'add');
            formData.append('id', String(product.id));
            formData.append('name', product.title ?? '');
            formData.append('price', String(product.price ?? 0));
            formData.append('image', product.image ?? '');

            try {
                const response = await fetch('add-to-wishlist.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Wishlist update failed');
                }

                buttonElement.classList.toggle('active', data.action === 'add');

                const badge = document.getElementById('wishlistCountBadge');
                if (badge) {
                    const count = Number(data.wishlistCount) || 0;
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'flex' : 'none';
                }

            } catch (error) {
                console.error('Wishlist error:', error);
                alert('មានបញ្ហាក្នុងការបន្ថែម Favorite។ សូមពិនិត្យ add-to-wishlist.php។');
            }
        }

        function hideOutsideDetail() {
            hiddenByDetail = [];
            let node = document.getElementById('detailPage');

            while (node && node !== document.body) {
                const parent = node.parentElement;
                if (!parent) break;

                Array.from(parent.children).forEach(sib => {
                    if (sib === node) return;
                    if (['SCRIPT', 'STYLE', 'LINK'].includes(sib.tagName)) return;
                    hiddenByDetail.push({ el: sib, display: sib.style.display });
                    sib.style.display = 'none';
                });

                node = parent;
            }

            document.body.dataset.oldPadding = document.body.style.paddingTop;
            document.body.style.paddingTop = '0';
        }

        function showOutsideDetail() {
            hiddenByDetail.forEach(item => {
                item.el.style.display = item.display;
            });
            hiddenByDetail = [];
            document.body.style.paddingTop = document.body.dataset.oldPadding || '';
        }

        function viewProductDetail(product) {
            currentProduct = product;
            qty = 1;

            document.getElementById('detailMainImg').src = product.image;
            document.getElementById('detailTitle').innerText = product.title;
            document.getElementById('detailPrice').innerText = `US $${product.price.toFixed(2)}`;
            document.getElementById('detailQty').innerText = qty;

            const thumbsContainer = document.getElementById('thumbnailsContainer');
            thumbsContainer.innerHTML = '';

            let imageList = (product.images && Array.isArray(product.images) && product.images.length > 0)
                ? product.images
                : [product.image];

            imageList.forEach((imgSrc, index) => {
                const imgElem = document.createElement('img');
                imgElem.src = imgSrc;
                imgElem.className = `thumb-img ${index === 0 ? 'active' : ''}`;
                imgElem.onclick = function () {
                    setMainImage(imgSrc, this);
                };
                thumbsContainer.appendChild(imgElem);
            });

            resetAndSelectDefaults();

            savedScrollY = window.scrollY;

            hideOutsideDetail();
            document.getElementById('catalogPage').style.display = 'none';
            document.getElementById('detailPage').classList.add('active');
            window.scrollTo(0, 0);
        }

        function setMainImage(src, activeThumb) {
            document.getElementById('detailMainImg').src = src;

            document.querySelectorAll('.thumb-img').forEach(thumb => thumb.classList.remove('active'));
            if (activeThumb) activeThumb.classList.add('active');
        }

        function selectColor(element) {
            document.querySelectorAll('.color-box').forEach(box => box.classList.remove('active'));
            element.classList.add('active');
            selectedColor = element.style.backgroundColor;
        }

        function selectSize(element) {
            document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');
            selectedSize = element.innerText;
        }

        function resetAndSelectDefaults() {
            const firstColor = document.querySelector('.color-box');
            if (firstColor) selectColor(firstColor);

            const firstSize = document.querySelector('.size-btn');
            if (firstSize) selectSize(firstSize);
        }

        function backToCatalog() {
            showOutsideDetail();
            document.getElementById('detailPage').classList.remove('active');
            document.getElementById('catalogPage').style.display = 'block';

            window.scrollTo(0, savedScrollY);
        }

        function updateQty(change) {
            qty = Math.max(1, qty + change);
            document.getElementById('detailQty').innerText = qty;

            if (currentProduct) {
                const totalPrice = currentProduct.price * qty;
                document.getElementById('detailPrice').innerText = `US $${totalPrice.toFixed(2)}`;
            }
        }

        function updateCartBadge(count) {
            const cartBtn = document.getElementById('cartBtn');
            if (!cartBtn) return;

            const cartContainer = cartBtn.parentElement;
            let badge = cartContainer.querySelector('.cart-badge');

            if (count <= 0) {
                if (badge) badge.remove();
                return;
            }

            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'cart-badge';
                cartContainer.appendChild(badge);
            }

            badge.textContent = count;
            badge.style.display = 'flex';
        }

        function addToCart() {
            if (!currentProduct) {
                alert('សូមជ្រើសរើស Product ជាមុនសិន។');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'add_to_cart');
            formData.append('id', currentProduct.id);
            formData.append('name', currentProduct.title);
            formData.append('price', currentProduct.price);
            formData.append('image', currentProduct.image);
            formData.append('quantity', qty);
            formData.append('size', selectedSize);
            formData.append('color', selectedColor);

            fetch('add-to-cart.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Server error: ' + response.status);
                    }
                    return response.json();
                })
                .then(async data => {
                    if (!data.success) {
                        throw new Error('Product was not added to cart.');
                    }

                    if (data.dbError){
                        alert('DB ERROR:\n' + data.dbError);
                    }

                    alert(
                        `បានបន្ថែម ${currentProduct.title}\n` +
                        `Size: ${selectedSize}\n` +
                        `Color: ${selectedColor}\n` +
                        `ចំនួន: ${qty}\n\n` +
                        `បានបន្ថែមទៅក្នុង Cart!`
                    );

                    // Update badge + dropdown ដោយមិន reload
                    if (typeof refreshCartUI === 'function') {
                        await refreshCartUI();
                    }

                    // ត្រឡប់ទៅ catalog នៅទីតាំងដើម
                    backToCatalog();
                })
                .catch(error => {
                    console.error('Add to cart error:', error);
                    alert('មានបញ្ហាក្នុងការបន្ថែម Product ទៅ Cart។ សូមព្យាយាមម្ដងទៀត។');
                });
        }
    </script>
</body>

</html>


