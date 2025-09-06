<?php
include './utils/db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/admin.css">
</head>

<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="admin-grid">
            <!-- Left empty column -->
            <div></div>

            <!-- Main admin container -->
            <section class="admin-container">
                <h1>Welcome, Admin!</h1>

                <!-- product list -->
                <div class="product-list">
                    <div class="product-list-header">
                        <h2>Product List</h2>
                        <button class="add-product-btn" onclick="openModal('addProductModal')">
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
                                                    class="edit-btn"
                                                    data-id="<?php echo $row['prodId']; ?>"
                                                    data-name="<?php echo htmlspecialchars($row['prodName'], ENT_QUOTES); ?>"
                                                    data-image="<?php echo htmlspecialchars($row['prodImage'], ENT_QUOTES); ?>"
                                                    data-price="<?php echo $row['prodPrice']; ?>"
                                                    onclick="openUpdateModal(this)">
                                                    <img src="./public/edit.svg" alt="edit" height="20">
                                                </button>
                                                <button
                                                    aria-label="Delete"
                                                    class="delete-btn"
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

                <!-- admins list -->
                <div class="admin-list">
                    <div class="admin-list-header">
                        <h2>Admin List</h2>
                        <button class="add-admin-btn" onclick="openModal('addAdminModal')">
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM admins";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><?php echo $row['aid']; ?></td>
                                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    aria-label="Delete"
                                                    class="delete-btn"
                                                    data-id="<?php echo $row['aid']; ?>"
                                                    onclick="openDeleteModal(this, 'admin')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>No Admins found</td></tr>";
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
                                $sql = "SELECT * FROM users";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><?php echo $row['uid']; ?></td>
                                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                                            <td class="action-buttons">
                                                <button
                                                    aria-label="Delete"
                                                    class="delete-btn"
                                                    data-id="<?php echo $row['uid']; ?>"
                                                    onclick="openDeleteModal(this, 'user')">
                                                    <img src="./public/delete.svg" alt="delete" height="20">
                                                </button>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>No Users found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Display session message -->
                <?php if (isset($_SESSION['msg'])): ?>
                    <div id="sessionAlert" class="alert <?php echo $_SESSION['status'] === 'success' ? 'alert-success' : 'alert-error'; ?>">
                        <?php echo htmlspecialchars($_SESSION['msg']); ?>
                    </div>
                    <?php
                    unset($_SESSION['msg'], $_SESSION['status']);
                    ?>
                <?php endif; ?>
            </section>

            <!-- Right empty column -->
            <div></div>
        </div>
    </main>

    <?php include './components/footer.php' ?>

    <!-- Add Product Modal -->
    <?php
    $modalId = "addProductModal";
    $modalTitle = "Add New Product";
    $modalContent = "
        <div class='modal-form'>
            <form method='POST' action='./actions/add-product.php' class='product-form'>
                <label for='product_id'>Product ID</label>
                <input type='text' id='product_id' name='product_id' required>

                <label for='product_name'>Product Name</label>
                <input type='text' id='product_name' name='product_name' required>

                <label for='product_image'>Product Image Link</label>
                <input type='url' id='product_image' name='product_image' required>

                <label for='product_price'>Product Price</label>
                <input type='number' step='0.01' id='product_price' name='product_price' required>

                <button type='submit' class='btn-create'>Create Product</button>
            </form>
        </div>
    ";
    include 'components/modal.php';
    ?>

    <!-- Update Product Modal -->
    <?php
    $modalId = "updateProductModal";
    $modalTitle = "Update Product";
    $modalContent = "
        <div class='modal-form'>
            <form method='POST' action='./actions/update-product.php' class='product-form'>
                <label for='product_id_update'>Product ID</label>
                <input type='text' id='product_id_update' name='product_id' readonly required>

                <label for='product_name_update'>Product Name</label>
                <input type='text' id='product_name_update' name='product_name' required>

                <label for='product_image_update'>Product Image Link</label>
                <input type='url' id='product_image_update' name='product_image' required>

                <label for='product_price_update'>Product Price</label>
                <input type='number' step='0.01' id='product_price_update' name='product_price' required>

                <button type='submit' class='btn-update'>Update Product</button>
            </form>
        </div>
    ";
    include 'components/modal.php';
    ?>

    <!-- Delete Product Modal -->
    <?php
    $modalId = "deleteProductModal";
    $modalTitle = "Confirm Delete";
    $modalContent = "
    <div class='modal-form'>
        <p>Are you sure you want to delete this product?</p>
        <form method='POST' action='./actions/delete-product.php' id='deleteProductForm'>
            <input type='hidden' name='product_id' id='delete_product_id'>
            <div class='modal-actions'>
                <button type='button' class='delbtn-cancel' onclick=\"closeModal('deleteProductModal')\">Cancel</button>
                <button type='submit' class='delbtn-delete'>Yes, Delete</button>
            </div>
        </form>
    </div>
    ";
    include 'components/modal.php';
    ?>

    <!-- Add Admin Modal -->
    <?php
    $modalId = "addAdminModal";
    $modalTitle = "Add New Admin";
    $modalContent = "
        <div class='modal-form'>
            <form method='POST' action='./actions/add-admin.php' class='admin-form'>

                <label for='admin_name'>Admin Name</label>
                <input type='text' id='admin_name' name='admin_name' required>
                
                <label for='admin_username'>Admin Username</label>
                <input type='text' id='admin_username' name='admin_username' required>

                <label for='admin_password'>Admin Password</label>
                <input type='password' id='admin_password' name='admin_password' required>

                <button type='submit' class='btn-create'>Create Admin</button>
            </form>
        </div>
    ";
    include 'components/modal.php';
    ?>

    <!-- Delete Admin Modal -->
    <?php
    $modalId = "deleteAdminModal";
    $modalTitle = "Confirm Delete";
    $modalContent = "
    <div class='modal-form'>
        <p>Are you sure you want to delete this admin?</p>
        <form method='POST' action='./actions/delete-admin.php' id='deleteAdminForm'>
            <input type='hidden' name='admin_id' id='delete_admin_id'>
            <div class='modal-actions'>
                <button type='button' class='delbtn-cancel' onclick=\"closeModal('deleteAdminModal')\">Cancel</button>
                <button type='submit' class='delbtn-delete'>Yes, Delete</button>
            </div>
        </form>
    </div>
    ";
    include 'components/modal.php';
    ?>

    <!-- Delete User Modal -->
    <?php
    $modalId = "deleteUserModal";
    $modalTitle = "Confirm Delete";
    $modalContent = "
    <div class='modal-form'>
        <p>Are you sure you want to delete this user?</p>
        <form method='POST' action='./actions/delete-user.php' id='deleteUserForm'>
            <input type='hidden' name='user_id' id='delete_user_id'>
            <div class='modal-actions'>
                <button type='button' class='delbtn-cancel' onclick=\"closeModal('deleteUserModal')\">Cancel</button>
                <button type='submit' class='delbtn-delete'>Yes, Delete</button>
            </div>
        </form>
    </div>
    ";
    include 'components/modal.php';
    ?>



    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add("show"), 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove("show");
            setTimeout(() => {
                modal.style.display = "none";
            }, 300);
        }

        function openUpdateModal(button) {
            const id = button.dataset.id;
            const name = button.dataset.name;
            const image = button.dataset.image;
            const price = button.dataset.price;

            document.getElementById('product_id_update').value = id;
            document.getElementById('product_name_update').value = name;
            document.getElementById('product_image_update').value = image;
            document.getElementById('product_price_update').value = price;

            openModal('updateProductModal');
        }

        // Close when clicking outside
        window.onclick = function(event) {
            const modals = ['addProductModal', 'updateProductModal', 'deleteProductModal', 'addAdminModal', 'deleteAdminModal', 'deleteUserModal'];
            modals.forEach(id => {
                const modal = document.getElementById(id);
                if (event.target === modal) closeModal(id);
            });
        }

        // Hide session alert after 10 seconds
        const alertBox = document.getElementById('sessionAlert');
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.add('fade-out');
                setTimeout(() => alertBox.remove(), 500);
            }, 10000);
        }

        function openDeleteModal(button, type = 'product') {
            const id = button.dataset.id;

            if (type === 'product') {
                document.getElementById('delete_product_id').value = id;
                openModal('deleteProductModal');
            } else if (type === 'admin') {
                document.getElementById('delete_admin_id').value = id;
                openModal('deleteAdminModal');
            } else if (type === 'user') {
                document.getElementById('delete_user_id').value = id;
                openModal('deleteUserModal');
            }
        }
    </script>

</body>

</html>