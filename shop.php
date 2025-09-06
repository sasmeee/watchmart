<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shop - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/shop.css">
</head>
<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="top-bar">
            <select id="sortSelect">
                <option value="">Sort by</option>
                <option value="lowToHigh">Price: Low to High</option>
                <option value="highToLow">Price: High to Low</option>
            </select>
        </div>

        <div class="product-grid" id="productGrid">
            <!-- Product 1 -->
            <div class="product-card" data-price="12000">
                <img src="a.jpg" class="product-image" alt="Rolex Daytona"/>
                <div class="product-name">Rolex Daytona</div>
                <div class="product-bottom">
                    <div class="product-price">$12,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card" data-price="6000">
                <img src="b.jpg" class="product-image" alt="Chanel J12"/>
                <div class="product-name">Chanel J12</div>
                <div class="product-bottom">
                    <div class="product-price">$6,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card" data-price="8000">
                <img src="c.jpg" class="product-image" alt="Breitling Chronomat"/>
                <div class="product-name">Breitling Chronomat</div>
                <div class="product-bottom">
                    <div class="product-price">$8,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card" data-price="30000">
                <img src="d.jpg" class="product-image" alt="AP Royal Oak"/>
                <div class="product-name">AP Royal Oak</div>
                <div class="product-bottom">
                    <div class="product-price">$30,000</div>
                    <button class="add-to-cart-btn" title="Add to Cart">+</button>
                </div>
            </div>
        </div>
    </main>

    <?php include './components/footer.php' ?>
    <script>
        const sortSelect = document.getElementById('sortSelect');
        const productGrid = document.getElementById('productGrid');

        sortSelect.addEventListener('change', () => {
            const cards = Array.from(productGrid.children);
            const sorted = sortSelect.value === 'lowToHigh'
                ? cards.sort((a, b) => +a.dataset.price - +b.dataset.price)
                : cards.sort((a, b) => +b.dataset.price - +a.dataset.price);
            productGrid.innerHTML = '';
            sorted.forEach(c => productGrid.appendChild(c));
        });

        productGrid.addEventListener('click', e => {
            if (e.target.classList.contains('add-to-cart-btn')) {
                const name = e.target.closest('.product-card').querySelector('.product-name').textContent;
                const price = e.target.closest('.product-card').querySelector('.product-price').textContent;
                alert(`✅ Added to cart: ${name} - ${price}`);
            }
        });
    </script>
</body>
</html>