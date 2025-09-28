<?php
// Include the shared student header
include 'php/student_header.php';

$alert_message = '';
$alert_type = '';
$student_id = $_SESSION['id'];

// --- HANDLE POST REQUESTS ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- Handle adding a new student item ---
    if (isset($_POST['post_item'])) {
        $item_name = trim($_POST['item_name']);
        $item_type = $_POST['item_type'];
        $inquiry_location = trim($_POST['inquiry_location']);
        $inquiry_time = trim($_POST['inquiry_time']);

        if (!empty($item_name) && !empty($item_type) && !empty($inquiry_location) && !empty($inquiry_time)) {
            $sql = "INSERT INTO student_items (student_id, item_name, item_type, inquiry_location, inquiry_time) VALUES (?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "issss", $student_id, $item_name, $item_type, $inquiry_location, $inquiry_time);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_message = "Your item has been posted successfully!"; $alert_type = 'success';
                } else {
                    $alert_message = "Error posting your item."; $alert_type = 'danger';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // --- Handle deleting a student item ---
    if (isset($_POST['delete_item'])) {
        $item_id_to_delete = (int)$_POST['item_id'];
        // Security check: Make sure the item belongs to the logged-in student
        $sql = "DELETE FROM student_items WHERE id = ? AND student_id = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ii", $item_id_to_delete, $student_id);
            if(mysqli_stmt_execute($stmt)){
                 $alert_message = "Your item has been deleted."; $alert_type = 'info';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// --- FETCH DATA FOR DISPLAY ---

// Fetch student-posted items
$student_items = [];
$sql_student_items = "SELECT si.id, si.student_id, si.item_name, si.item_type, si.inquiry_location, si.inquiry_time, s.first_name, s.last_name 
                      FROM student_items si
                      JOIN students s ON si.student_id = s.id
                      ORDER BY si.created_at DESC";
if($result = mysqli_query($link, $sql_student_items)){
    while($row = mysqli_fetch_assoc($result)){
        $student_items[] = $row;
    }
}

// Fetch campus shops and their items
$shops = [];
$sql_shops = "SELECT id, shop_name FROM shops ORDER BY shop_name ASC";
if ($result_shops = mysqli_query($link, $sql_shops)) {
    while ($shop = mysqli_fetch_assoc($result_shops)) {
        $shop_items = [];
        $sql_items = "SELECT item_name FROM shop_items WHERE shop_id = ? AND is_available = TRUE";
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
    <title>Marketplace</title>
    
    <main class="container my-4">
        <h1 class="fw-bold text-success mb-4">Student Marketplace</h1>

        <?php if (!empty($alert_message)): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header fw-bold bg-success text-white"><i class="bi bi-plus-circle-fill me-2"></i>Post an Item for Sale or Borrow</div>
                    <div class="card-body">
                        <form action="marketplace.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="item_name" class="form-label">Item Name</label>
                                    <input type="text" name="item_name" id="item_name" class="form-control" placeholder="e.g., Engineering Graphics Textbook" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="item_type" class="form-label">Type</label>
                                    <select name="item_type" id="item_type" class="form-select" required>
                                        <option value="For Sale">For Sale</option>
                                        <option value="For Borrow">For Borrow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="inquiry_location" class="form-label">Inquiry Location</label>
                                    <input type="text" name="inquiry_location" id="inquiry_location" class="form-control" placeholder="e.g., Library Entrance" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="inquiry_time" class="form-label">Best Time for Inquiry</label>
                                    <input type="text" name="inquiry_time" id="inquiry_time" class="form-control" placeholder="e.g., 4 PM - 6 PM" required>
                                </div>
                            </div>
                            <button type="submit" name="post_item" class="btn btn-success">Post My Item</button>
                        </form>
                    </div>
                </div>

                <h2 class="h4 mb-3">Items from Students</h2>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <?php if(!empty($student_items)): ?>
                        <?php foreach($student_items as $item): ?>
                            <div class="col">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                            <span class="badge <?php echo $item['item_type'] == 'For Sale' ? 'bg-primary' : 'bg-warning text-dark'; ?>"><?php echo htmlspecialchars($item['item_type']); ?></span>
                                        </div>
                                        <h6 class="card-subtitle mb-2 text-muted">Posted by <?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?></h6>
                                        <p class="card-text mb-1"><i class="bi bi-geo-alt-fill me-2"></i>Meet at: <?php echo htmlspecialchars($item['inquiry_location']); ?></p>
                                        <p class="card-text"><i class="bi bi-clock-fill me-2"></i>Inquire around: <?php echo htmlspecialchars($item['inquiry_time']); ?></p>
                                    </div>
                                    <?php if($item['student_id'] == $student_id): // Show delete button only if it's the user's own item ?>
                                    <div class="card-footer bg-transparent border-0 text-end">
                                        <form action="marketplace.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_item" class="btn btn-danger btn-sm">Delete My Post</button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12"><p class="text-muted">No students have posted any items yet.</p></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <h2 class="h4 mb-3">Campus Shops</h2>
                <?php if(!empty($shops)): ?>
                    <?php foreach($shops as $shop): ?>
                        <div class="card shadow-sm mb-3">
                            <div class="card-header fw-bold"><i class="bi bi-shop-window me-2"></i><?php echo htmlspecialchars($shop['shop_name']); ?></div>
                            <div class="card-body">
                                <?php if(!empty($shop['items'])): ?>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach($shop['items'] as $item): ?>
                                            <li class="list-group-item"><?php echo htmlspecialchars($item['item_name']); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No items listed by the admin.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No campus shops have been added by the admin yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>