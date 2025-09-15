<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WatchMart</title>
  <link rel="stylesheet" href="styles/globals.css">
  <link rel="stylesheet" href="styles/form.css">
  <link rel="stylesheet" href="styles/button.css">
  <link rel="stylesheet" href="styles/home.css">
  <link rel="stylesheet" href="styles/card.css">
</head>

<body>
  <?php include './components/navbar.php'; ?>
  <?php include './utils/db.php'; ?>

  <main>
    <div class="home-grid">
      <div></div>

      <section class="home-content">
        <!-- Hero Section -->
        <div class="home-hero">
          <img src="./public/hero-bg.png" alt="Hero Image">
        </div>

        <!-- New Arrivals Section -->
        <div class="home-item-section">
          <div class="home-sub-header">
            <h2>New Arrivals</h2>
          </div>
          <div class="card home-items">
            <?php
            $sql = "SELECT prodId, prodName, prodImage, prodPrice 
                    FROM products 
                    ORDER BY created_at DESC 
                    LIMIT 4";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
            ?>
                <div class="item-card">
                  <img src="<?php echo htmlspecialchars($row['prodImage']); ?>" alt="<?php echo htmlspecialchars($row['prodName']); ?>">
                  <p><?php echo htmlspecialchars($row['prodName']); ?></p>
                  <p class="price">LKR<?php echo number_format($row['prodPrice'], 2); ?></p>
                </div>
            <?php
              }
            } else {
              echo "<p>No new arrivals yet.</p>";
            }
            ?>
          </div>
        </div>

        <!-- Best Deals Section -->
        <div class="home-item-section">
          <div class="home-sub-header">
            <h2>Best Deals</h2>
          </div>
          <div class="card home-items">
            <?php
            $sql = "SELECT bd.id, bd.discount_percentage, p.prodName, p.prodImage, p.prodPrice
                    FROM best_deals bd
                    LEFT JOIN products p ON bd.product_id = p.prodId
                    WHERE bd.product_id IS NOT NULL";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $discount = (float)$row['discount_percentage'];
                $price = (float)$row['prodPrice'];
                $discountedPrice = $price - ($price * $discount / 100);
            ?>
                <div class="item-card">
                  <p class="discount"><?php echo $discount; ?>%</p>
                  <img src="<?php echo htmlspecialchars($row['prodImage']); ?>" alt="<?php echo htmlspecialchars($row['prodName']); ?>">
                  <p><?php echo htmlspecialchars($row['prodName']); ?></p>
                  <p class="price">LKR<?php echo number_format($discountedPrice, 2); ?></p>
                </div>
            <?php
              }
            } else {
              echo "<p>No deals available right now.</p>";
            }
            ?>
          </div>
        </div>
      </section>

      <div></div>
    </div>
  </main>

  <?php include './components/footer.php'; ?>
</body>

</html>