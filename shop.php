<?php
include './utils/db.php';
include './components/navbar.php';

// Handle sorting
$sortQuery = "prodPrice ASC";
if (isset($_GET['sort'])) {
    if ($_GET['sort'] === "price-desc") {
        $sortQuery = "prodPrice DESC";
    } elseif ($_GET['sort'] === "price-asc") {
        $sortQuery = "prodPrice ASC";
    }
}

$sql = "SELECT prodId, prodName, prodPrice, prodImage FROM products ORDER BY $sortQuery";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Shop - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/form.css">
    <link rel="stylesheet" href="styles/button.css">
    <link rel="stylesheet" href="styles/card.css">
    <link rel="stylesheet" href="styles/shop.css">
</head>

<body>
    <main>
        <div class="shop-grid">
            <div></div>

            <section class="shop-content">
                <div class="shop-header">
                    <form action="" method="GET" class="form-content">
                        <select name="sort" id="sort" onchange="this.form.submit()">
                            <option value="price-asc" <?= (isset($_GET['sort']) && $_GET['sort'] === "price-asc") ? "selected" : "" ?>>Price: Low to High</option>
                            <option value="price-desc" <?= (isset($_GET['sort']) && $_GET['sort'] === "price-desc") ? "selected" : "" ?>>Price: High to Low</option>
                        </select>
                    </form>
                </div>

                <div class="shop-cards">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <div class="card">
                                <img src="<?= htmlspecialchars($row['prodImage']) ?>" alt="<?= htmlspecialchars($row['prodName']) ?>">
                                <h2><?= htmlspecialchars($row['prodName']) ?></h2>
                                <div class="card-footer">
                                    <p>LKR <?= number_format($row['prodPrice'], 2) ?></p>
                                    <button class="btn btn-secondary">
                                        <img src="./public/wishlist.svg" alt="wishlist" height="20">
                                    </button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No products found.</p>
                    <?php endif; ?>
                </div>
            </section>

            <div></div>
        </div>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>