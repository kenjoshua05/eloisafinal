    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: super-admin/login.php");
        exit;
    }

    require_once "db.php";

    if (!isset($_GET['product_id'])) {
        die("Product not found");
    }

    $product_id = (int) $_GET['product_id'];

    // Fetch product
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found");
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order - <?php echo htmlspecialchars($product['name']); ?></title>
        <link rel="stylesheet" href="style2.css">
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    </head>
    <body class="order-page-body">
        <div class="order-page-container">
            <div class="order-page-header">
                <button class="order-back-btn" onclick="history.back()">
                    <i data-lucide="chevron-left"></i>
                    Back to Products
                </button>
                <h1 class="order-page-title">Place Your Order</h1>
                <p class="order-page-subtitle">Review your selection and provide delivery details</p>
            </div>

            <div class="order-page-content">
                <!-- Product Preview Card -->
                <div class="order-product-card">
                 <div class="order-product-header">
                    <h2 class="order-product-title"><?php echo htmlspecialchars($product['name']); ?></h2>
                </div>

                <?php if (!empty($product['image'])): ?>
                <div class="order-product-image-container">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                        alt="<?php echo htmlspecialchars($product['name']); ?>" 
                        class="order-product-image">
                </div>
                <?php endif; ?>

                <div class="order-product-info-bottom">
                    <div class="order-product-price">
                        ₱<?php echo number_format($product['price'], 2); ?>
                    </div>
                    <p class="order-product-stock">
                        <strong>Stock:</strong>
                        <?php echo (int)$product['stocks']; ?>
                    </p>
                </div>

                    <?php if (!empty($product['description'])): ?>
                    <div class="order-product-description">
                        <h3>Product Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Order Form -->
                <div class="order-form-card">
                    <div class="order-form-header">
                        <h3>Order Details</h3>
                        <p>Fill in the information below to complete your order</p>
                    </div>

                    <form action="place_order.php" method="POST" class="order-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="latitude" id="orderLatitude">
                        <input type="hidden" name="longitude" id="orderLongitude">

                        <!-- Quantity Section -->
                        <div class="order-form-section">
                            <div class="order-form-group">
                                <label for="quantity" class="order-form-label">
                                    <i data-lucide="package"></i>
                                    Quantity
                                </label>
                                <div class="order-quantity-wrapper">
                                    <button type="button" class="order-quantity-btn" onclick="adjustQuantity(-1)">
                                        <i data-lucide="minus"></i>
                                    </button>
                                    <input type="number" 
                                        name="quantity" 
                                        id="quantity" 
                                        value="1" 
                                        min="1" 
                                        max="<?php echo $product['stocks']; ?>" 
                                        class="order-quantity-input" 
                                        required>
                                    <button type="button" class="order-quantity-btn" onclick="adjustQuantity(1)">
                                        <i data-lucide="plus"></i>
                                    </button>
                                </div>
                                <div class="order-total-preview">
                                    Total: <span id="totalPrice">₱<?php echo number_format($product['price'], 2); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Section -->
                        <div class="order-form-section">
                            <h4 class="order-section-title">
                                <i data-lucide="map-pin"></i>
                                Delivery Information
                            </h4>
                            
                            <div class="order-form-group">
                                <label for="address" class="order-form-label">Delivery Address</label>
                                <textarea name="address" id="address" rows="3" class="order-form-textarea" 
                                        placeholder="Enter your complete delivery address..." required></textarea>
                            </div>

                            <div class="order-form-group">
                                <label class="order-form-label">Pin Your Exact Location</label>
                                <p class="order-form-helper">Click or drag the marker to set your precise delivery location</p>
                                <div id="orderMap" class="order-map-container"></div>
                                <div class="order-coordinates-display">
                                    <small>Coordinates: <span id="coordinatesDisplay">13.2925, 123.4856</span></small>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="order-form-section">
                            <h4 class="order-section-title">
                                <i data-lucide="credit-card"></i>
                                Payment Method
                            </h4>
                            
                            <div class="order-payment-method">
                                <div class="order-payment-option selected">
                                    <i data-lucide="banknote"></i>
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <p>Pay when your order arrives</p>
                                    </div>
                                    <i data-lucide="check-circle" class="order-payment-check"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="order-summary-card">
                            <h4>Order Summary</h4>
                            <div class="order-summary-row">
                                <span>Subtotal:</span>
                                <span id="summarySubtotal">₱<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            <div class="order-summary-row">
                                <span>Delivery Fee:</span>
                                <span>FREE</span>
                            </div>
                            <div class="order-summary-row order-summary-total">
                                <span>Total:</span>
                                <span id="summaryTotal">₱<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                        </div>

                        <button 
                            type="submit" 
                            class="order-submit-btn" 
                            id="orderButton"
                            <?php echo ($product['stocks'] <= 0) ? 'disabled style="opacity:0.6;cursor:not-allowed;"' : ''; ?>>
                            <i data-lucide="shopping-cart"></i>
                            <?php echo ($product['stocks'] > 0) ? 'Place Order' : 'Out of Stock'; ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script>
            lucide.createIcons();

            const productPrice = <?php echo $product['price']; ?>;
            const maxStock = <?php echo $product['stocks']; ?>;
            const map = L.map('orderMap').setView([13.2925, 123.4856], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([13.2925, 123.4856], { draggable: true }).addTo(map);

            function updateLocation(lat, lng) {
                document.getElementById("orderLatitude").value = lat;
                document.getElementById("orderLongitude").value = lng;
                document.getElementById("coordinatesDisplay").textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            }
            updateLocation(13.2925, 123.4856);

            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateLocation(position.lat, position.lng);
            });

            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                updateLocation(e.latlng.lat, e.latlng.lng);
            });

            // Quantity logic
            function adjustQuantity(change) {
                const input = document.getElementById('quantity');
                let value = parseInt(input.value) || 1;
                value = Math.min(Math.max(1, value + change), maxStock);
                input.value = value;
                updateTotals();
            }

            function updateTotals() {
                const quantity = parseInt(document.getElementById('quantity').value) || 1;
                const total = productPrice * quantity;
                document.getElementById('totalPrice').textContent = `₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
                document.getElementById('summarySubtotal').textContent = `₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
                document.getElementById('summaryTotal').textContent = `₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
            }

            document.getElementById('quantity').addEventListener('input', function() {
                if (this.value > maxStock) this.value = maxStock;
                if (this.value < 1) this.value = 1;
                updateTotals();
            });

            updateTotals();
        </script>
    </body>
    </html>
