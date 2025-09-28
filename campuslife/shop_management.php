<?php
// Include the shared admin header
include 'php/admin_header.php';

$alert_message = '';
$alert_type = '';
$admin_id = $_SESSION['id'];

// --- HANDLE ALL POST REQUESTS ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Add a new shop ---
    if (isset($_POST['add_shop'])) {
        $shop_name = trim($_POST['shop_name']);
        if (!empty($shop_name)) {
            $sql = "INSERT INTO shops (shop_name, added_by) VALUES (?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $shop_name, $admin_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_message = "New shop added successfully!"; $alert_type = 'success';
                } else {
                    $alert_message = "Error adding shop."; $alert_type = 'danger';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // --- Add an item to a shop ---
    if (isset($_POST['add_item'])) {
        $shop_id = (int)$_POST['shop_id'];
        $item_name = trim($_POST['item_name']);
        if (!empty($item_name) && $shop_id > 0) {
            $sql = "INSERT INTO shop_items (shop_id, item_name, updated_by) VALUES (?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "isi", $shop_id, $item_name, $admin_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_message = "Item added successfully!"; $alert_type = 'success';
                } else {
                    $alert_message = "Error adding item."; $alert_type = 'danger';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    
    // --- Delete a shop item ---
    if (isset($_POST['delete_item'])) {
        $item_id = (int)$_POST['item_id'];
        $sql = "DELETE FROM shop_items WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $item_id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_message = "Item deleted successfully!"; $alert_type = 'success';
            }
            mysqli_stmt_close($stmt);
        }
    }

    // --- Delete an entire shop ---
    if (isset($_POST['delete_shop'])) {
        $shop_id = (int)$_POST['shop_id'];
        $sql = "DELETE FROM shops WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $shop_id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_message = "Shop deleted successfully!"; $alert_type = 'success';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// --- FETCH ALL SHOPS AND THEIR ITEMS FOR DISPLAY ---
$shops = [];
$sql_shops = "SELECT id, shop_name FROM shops ORDER BY shop_name ASC";
if ($result_shops = mysqli_query($link, $sql_shops)) {
    while ($shop = mysqli_fetch_assoc($result_shops)) {
        $shop_items = [];
        $sql_items = "SELECT id, item_name FROM shop_items WHERE shop_id = ?";
        if ($stmt_items = mysqli_prepare($link, $sql_items)) {
            mysqli_stmt_bind_param($stmt_items, "i", $shop['id']);
            mysqli_stmt_execute($stmt_items);
            $result_items = mysqli_stmt_get_result($stmt_items);
            while ($item = mysqli_fetch_assoc($result_items)) {
                $shop_items[] = $item;
            }
            mysqli_stmt_close($stmt_items);
        }
        $shop['items'] = $shop_items;
        $shops[] = $shop;
    }
}
?>
    <title>Shop & Item Management</title>
    
    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-success">Shop & Item Management</h1>
            <a href="admin_dashboard.php" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        </div>

        <?php if (!empty($alert_message)): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold bg-success text-white"><i class="bi bi-plus-circle-fill me-2"></i>Add a New Campus Shop</div>
            <div class="card-body">
                <form action="shop_management.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="shop_name" class="form-control" placeholder="e.g., University Bookstore" required>
                        <button type="submit" name="add_shop" class="btn btn-success">Add Shop</button>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="h4 mb-3">Existing Shops</h2>
        <div class="row">
            <?php if (!empty($shops)): ?>
                <?php foreach ($shops as $shop): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5"><?php echo htmlspecialchars($shop['shop_name']); ?></span>
                                <form action="shop_management.php" method="POST" onsubmit="return confirm('Are you sure? This will delete the shop and all its items.');">
                                    <input type="hidden" name="shop_id" value="<?php echo $shop['id']; ?>">
                                    <button type="submit" name="delete_shop" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </div>
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">Available Items</h6>
                                <?php if (!empty($shop['items'])): ?>
                                    <ul class="list-group list-group-flush mb-3">
                                        <?php foreach ($shop['items'] as $item): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <?php echo htmlspecialchars($item['item_name']); ?>
                                                <form action="shop_management.php" method="POST">
                                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" name="delete_item" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                                                </form>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No items added yet.</p>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <form action="shop_management.php" method="POST">
                                    <div class="input-group">
                                        <input type="hidden" name="shop_id" value="<?php echo $shop['id']; ?>">
                                        <input type="text" name="item_name" class="form-control" placeholder="Add new item..." required>
                                        <button class="btn btn-outline-success" type="submit" name="add_item">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-muted">No shops have been added yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>