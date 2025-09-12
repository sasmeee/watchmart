<?php
include './utils/db.php';
include './components/navbar.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 1) {
    $_SESSION['status'] = 'error';
    $_SESSION['msg'] = 'You are not authorized to access the admin dashboard!';
    header("Location: dashboard.php");
    exit();
}

$productOptions = "<option value=''>-- Select Product --</option>";
$prodResult = $conn->query("SELECT prodId, prodName, prodPrice FROM products");
if ($prodResult && $prodResult->num_rows > 0) {
    while ($p = $prodResult->fetch_assoc()) {
        $id = $p['prodId'];
        $name = htmlspecialchars($p['prodName']);
        $price = number_format($p['prodPrice'], 2);
        $productOptions .= "<option value='{$id}' data-price='{$p['prodPrice']}'>{$name} (LKR {$price})</option>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/admin.css">
    <link rel="stylesheet" href="styles/modal.css">
    <link rel="stylesheet" href="styles/form.css">
    <link rel="stylesheet" href="styles/button.css">
</head>

<body>
    <main>
        <div class="admin-grid">
            <!-- left empty column -->
            <div></div>

            <!-- main container -->
            <section class="admin-container">
                <div class="admin-header">
                    <h1>Admin Dashboard</h1>
                    <p>You can manage products, admins and users from here</p>
                </div>

                <!-- products list -->
                <div class="product-list">
                    <div class="product-list-header">
                        <h2>Product List</h2>
                        <button class="btn btn-primary" onclick="openModal('addProductModal')">
                            <img src="./public/add.svg" alt="Add" />
                            Add Product
                        </button>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Preview</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM products";
                                $result = $conn->query($sql);
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><?php echo $row['prodId']; ?></td>
                                            <td><?php echo htmlspecialchars($row['prodName']); ?></td>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($row['prodImage']); ?>"
                                                    alt="<?php echo htmlspecialchars($row['prodName']); ?> Preview"
                                                    height="32" />
                                            </td>
                                            <td>LKR <?php echo number_format($row['prodPrice'], 2); ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    aria-label="Edit"
                                                    class="btn btn-secondary"
                                                    data-id="<?php echo $row['prodId']; ?>"
                                                    data-name="<?php echo htmlspecialchars($row['prodName'], ENT_QUOTES); ?>"
                                                    data-image="<?php echo htmlspecialchars($row['prodImage'], ENT_QUOTES); ?>"
                                                    data-price="<?php echo $row['prodPrice']; ?>"
                                                    onclick="openUpdateModal(this)">
                                                    <img src="./public/edit.svg" alt="edit" height="20">
                                                </button>
                                                <button
                                                    aria-label="Delete"
                                                    class="btn btn-danger"
                                                    data-id="<?php echo $row['prodId']; ?>"
                                                    onclick="openDeleteModal(this, 'product')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>No products found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- best deals list -->
                <div class="best-deals-list">
                    <div class="product-list-header">
                        <h2>Best Deals List</h2>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Preview</th>
                                    <th>Price</th>
                                    <th>Discount %</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT bd.id AS slot, bd.discount_percentage, p.prodId, p.prodName, p.prodImage, p.prodPrice
                                        FROM best_deals bd
                                        LEFT JOIN products p ON bd.product_id = p.prodId
                                        ORDER BY bd.id ASC
                                        ";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $prodName = $row['prodName'] ?? 'Not selected';
                                        $prodPrice = $row['prodPrice'] ?? 0;
                                        $discount = $row['discount_percentage'] ?? 0;
                                        $finalPrice = $prodPrice - ($prodPrice * $discount / 100);
                                ?>
                                        <tr>
                                            <td><?php echo $row['slot']; ?></td>
                                            <td><?php echo htmlspecialchars($prodName); ?></td>
                                            <td>
                                                <?php if ($prodPrice > 0): ?>
                                                    <img src="<?php echo htmlspecialchars($row['prodImage']); ?>" alt="<?php echo htmlspecialchars($prodName); ?> Preview" height="32">
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $prodPrice > 0 ? 'LKR ' . number_format($prodPrice, 2) : '-'; ?></td>
                                            <td><?php echo $discount > 0 ? $discount . '%' : '-'; ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    class="btn btn-secondary"
                                                    data-slot="<?php echo $row['slot']; ?>"
                                                    data-product-id="<?php echo $row['prodId']; ?>"
                                                    data-discount="<?php echo $discount; ?>"
                                                    onclick="openEditDealModal(this)">
                                                    <img src="./public/edit.svg" alt="edit" height="20">
                                                </button>
                                                <button
                                                    aria-label="Delete"
                                                    class="btn btn-danger"
                                                    data-slot="<?php echo $row['slot']; ?>"
                                                    onclick="openDeleteModal(this, 'deal')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='7'>No best deals assigned</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- admins list -->
                <div class="admin-list">
                    <div class="admin-list-header">
                        <h2>Admin List</h2>
                        <button class="btn btn-primary" onclick="openModal('addAdminModal')">
                            <img src="./public/add.svg" alt="Add" />
                            Add Admin
                        </button>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM users WHERE role = 1";
                                $result = $conn->query($sql);
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    aria-label="Delete"
                                                    class="btn btn-danger"
                                                    data-id="<?php echo $row['id']; ?>"
                                                    onclick="openDeleteModal(this, 'admin')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='4'>No Admins found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- users list -->
                <div class="users-list">
                    <div class="users-list-header">
                        <h2>Registered Users</h2>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Location</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM users WHERE role = 0";
                                $result = $conn->query($sql);
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    aria-label="Delete"
                                                    class="btn btn-danger"
                                                    data-id="<?php echo $row['id']; ?>"
                                                    onclick="openDeleteModal(this, 'user')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No Users found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- session messages -->
                <?php if (isset($_SESSION['msg'])): ?>
                    <div id="sessionAlert" class="alert <?php echo $_SESSION['status'] === 'success' ? 'alert-success' : 'alert-error'; ?>">
                        <?php echo htmlspecialchars($_SESSION['msg']); ?>
                    </div>
                    <?php
                    unset($_SESSION['msg'], $_SESSION['status']);
                    ?>
                <?php endif; ?>

            </section>

            <!-- right empty column -->
            <div></div>
        </div>
    </main>

    <?php include './components/footer.php' ?>

    <?php
    $modals = [
        [
            'id' => 'addProductModal',
            'title' => 'Add New Product',
            'content' => "
            <form method='POST' action='./actions/add-product.php' class='form-content'>
                <label>Product ID</label>
                <input type='number' name='product_id' required>
                <label>Product Name</label>
                <input type='text' name='product_name' required>
                <label>Product Image Link</label>
                <input type='url' name='product_image' required>
                <label>Product Price</label>
                <input type='number' step='0.01' name='product_price' required>
                <button type='submit' class='btn btn-primary'>Create Product</button>
            </form>"
        ],
        [
            'id' => 'updateProductModal',
            'title' => 'Update Product',
            'content' => "
            <form method='POST' action='./actions/update-product.php' class='form-content'>
                <label>Product ID</label>
                <input type='text' id='product_id_update' name='product_id' readonly required>
                <label>Product Name</label>
                <input type='text' id='product_name_update' name='product_name' required>
                <label>Product Image Link</label>
                <input type='url' id='product_image_update' name='product_image' required>
                <label>Product Price</label>
                <input type='number' step='0.01' id='product_price_update' name='product_price' required>
                <button type='submit' class='btn btn-primary'>Update Product</button>
            </form>"
        ],
        [
            'id' => 'deleteProductModal',
            'title' => 'Confirm Delete',
            'content' => "
            <p>Are you sure you want to delete this product?</p>
            <form method='POST' action='./actions/delete-product.php' id='deleteProductForm'>
                <input type='hidden' name='product_id' id='delete_product_id'>
                <div class='modal-actions'>
                    <button type='button' class='btn btn-secondary' onclick=\"closeModal('deleteProductModal')\">Cancel</button>
                    <button type='submit' class='btn btn-danger'>Yes, Delete</button>
                </div>
            </form>"
        ],
        [
            'id' => 'addAdminModal',
            'title' => 'Add New Admin',
            'content' => "
            <form method='POST' action='./actions/add-admin.php' class='form-content'>
                <label>Full Name</label>
                <input type='text' name='name' required>
                <label>Email</label>
                <input type='email' name='email' required>
                <label>Username</label>
                <input type='text' name='username' required>
                <label>Password</label>
                <input type='password' name='password' required>
                <button type='submit' class='btn btn-primary'>Create Admin</button>
            </form>"
        ],
        [
            'id' => 'deleteAdminModal',
            'title' => 'Confirm Delete',
            'content' => "
            <p>Are you sure you want to delete this admin?</p>
            <form method='POST' action='./actions/delete-admin.php' id='deleteAdminForm'>
                <input type='hidden' name='admin_id' id='delete_admin_id'>
                <div class='modal-actions'>
                    <button type='button' class='btn btn-secondary' onclick=\"closeModal('deleteAdminModal')\">Cancel</button>
                    <button type='submit' class='btn btn-danger'>Yes, Delete</button>
                </div>
            </form>"
        ],
        [
            'id' => 'deleteUserModal',
            'title' => 'Confirm Delete',
            'content' => "
            <p>Are you sure you want to delete this user?</p>
            <form method='POST' action='./actions/delete-user.php' id='deleteUserForm'>
                <input type='hidden' name='user_id' id='delete_user_id'>
                <div class='modal-actions'>
                    <button type='button' class='btn btn-secondary' onclick=\"closeModal('deleteUserModal')\">Cancel</button>
                    <button type='submit' class='btn btn-danger'>Yes, Delete</button>
                </div>
            </form>"
        ],
        [
            'id' => 'editDealModal',
            'title' => 'Edit Deal Slot',
            'content' => "
            <form method='POST' action='./actions/edit-deal.php' class='form-content'>
                <input type='hidden' name='slot_id' id='deal_slot_id'>
                <label>Product</label>
                <select name='product_id' id='deal_product_id' required>
                    {$productOptions}
                </select>
                <label>Discount Percentage</label>
                <input type='number' name='discount_percentage' id='deal_discount' min='0' max='100' step='0.01' required>
                <div class='price-preview'>
                    <p>Original Price: <span id='original_price'>-</span></p>
                    <p>Final Price: <span id='final_price'>-</span></p>
                </div>

                <button type='submit' class='btn btn-primary'>Update Deal</button>
            </form>"
        ],
        [
            'id' => 'deleteDealModal',
            'title' => 'Confirm Deal Removal',
            'content' => "
            <p>Are you sure you want to remove this deal?</p>
            <form method='POST' action='./actions/delete-deal.php' id='deleteDealForm'>
                <input type='hidden' name='slot_id' id='delete_deal_slot'>
                <div class='modal-actions'>
                    <button type='button' class='btn btn-secondary' onclick=\"closeModal('deleteDealModal')\">Cancel</button>
                    <button type='submit' class='btn btn-danger'>Yes, Remove</button>
                </div>
            </form>"
        ],

    ];

    foreach ($modals as $modal) {
        $modalId = $modal['id'];
        $modalTitle = $modal['title'];
        $modalContent = $modal['content'];
        include 'components/modal.php';
    }
    ?>

    <script>
        // Modal open/close functions
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add("show"), 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove("show");
            setTimeout(() => modal.style.display = "none", 300);
        }

        // open update modal and set values
        function openUpdateModal(button) {
            document.getElementById('product_id_update').value = button.dataset.id;
            document.getElementById('product_name_update').value = button.dataset.name;
            document.getElementById('product_image_update').value = button.dataset.image;
            document.getElementById('product_price_update').value = button.dataset.price;
            openModal('updateProductModal');
        }

        // open delete modal and set id
        function openDeleteModal(button, type) {
            const id = button.dataset.id;
            const slot = button.dataset.slot;

            if (type === 'product') {
                document.getElementById('delete_product_id').value = id;
                openModal('deleteProductModal');
            } else if (type === 'admin') {
                document.getElementById('delete_admin_id').value = id;
                openModal('deleteAdminModal');
            } else if (type === 'user') {
                document.getElementById('delete_user_id').value = id;
                openModal('deleteUserModal');
            } else if (type === 'deal') {
                document.getElementById('delete_deal_slot').value = slot;
                openModal('deleteDealModal');
            }
        }

        // open edit deals menu
        function openEditDealModal(button) {
            document.getElementById('deal_slot_id').value = button.dataset.slot;
            document.getElementById('deal_discount').value = button.dataset.discount;

            const productSelect = document.getElementById('deal_product_id');
            if (button.dataset.productId) {
                productSelect.value = button.dataset.productId;
                const price = productSelect.selectedOptions[0]?.dataset.price || 0;
                document.getElementById('original_price').innerText = "LKR " + parseFloat(price).toFixed(2);
                const discount = parseFloat(button.dataset.discount) || 0;
                const finalPrice = price - (price * discount / 100);
                document.getElementById('final_price').innerText = "LKR " + finalPrice.toFixed(2);
            } else {
                productSelect.value = "";
                document.getElementById('original_price').innerText = "-";
                document.getElementById('final_price').innerText = "-";
            }

            openModal('editDealModal');
        }

        // Update preview live
        document.addEventListener('input', function(e) {
            if (e.target.id === 'deal_discount' || e.target.id === 'deal_product_id') {
                const productSelect = document.getElementById('deal_product_id');
                const price = parseFloat(productSelect.selectedOptions[0]?.dataset.price || 0);
                const discount = parseFloat(document.getElementById('deal_discount').value || 0);
                if (price > 0) {
                    document.getElementById('original_price').innerText = "LKR " + price.toFixed(2);
                    const finalPrice = price - (price * discount / 100);
                    document.getElementById('final_price').innerText = "LKR " + finalPrice.toFixed(2);
                } else {
                    document.getElementById('original_price').innerText = "-";
                    document.getElementById('final_price').innerText = "-";
                }
            }
        });

        const alertBox = document.getElementById('sessionAlert');
        if (alertBox) setTimeout(() => {
            alertBox.classList.add('fade-out');
            setTimeout(() => alertBox.remove(), 500);
        }, 5000); // 5000ms for 5s
    </script>

</body>

</html>