<?php
// Include the shared admin header
include 'php/admin_header.php';

$alert_message = '';
$alert_type = '';
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$admin_id = $_SESSION['id'];

// --- FORM PROCESSING FOR MESS MENU ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['items'])) {
    $menu_date = $_POST['menu_date'];
    $meal_type = $_POST['meal_type'];
    $items = trim($_POST['items']);

    if (!empty($menu_date) && !empty($meal_type) && !empty($items)) {
        $sql_check = "SELECT id FROM mess_menu WHERE menu_date = ? AND meal_type = ?";
        if ($stmt_check = mysqli_prepare($link, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "ss", $menu_date, $meal_type);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);

            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                // UPDATE
                $sql_update = "UPDATE mess_menu SET items = ?, updated_by = ?, updated_at = NOW() WHERE menu_date = ? AND meal_type = ?";
                if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                    mysqli_stmt_bind_param($stmt_update, "siss", $items, $admin_id, $menu_date, $meal_type);
                    if (mysqli_stmt_execute($stmt_update)) { $alert_message = ucfirst($meal_type) . " menu updated successfully!"; $alert_type = 'success'; }
                    mysqli_stmt_close($stmt_update);
                }
            } else {
                // INSERT
                $sql_insert = "INSERT INTO mess_menu (menu_date, meal_type, items, updated_by) VALUES (?, ?, ?, ?)";
                if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
                    mysqli_stmt_bind_param($stmt_insert, "sssi", $menu_date, $meal_type, $items, $admin_id);
                    if (mysqli_stmt_execute($stmt_insert)) { $alert_message = ucfirst($meal_type) . " menu saved successfully!"; $alert_type = 'success'; }
                    mysqli_stmt_close($stmt_insert);
                }
            }
            mysqli_stmt_close($stmt_check);
        }
    }
}

// --- FETCH MENU DATA FOR THE SELECTED DATE ---
$breakfast_items = $lunch_items = $dinner_items = '';
$sql_fetch = "SELECT meal_type, items FROM mess_menu WHERE menu_date = ?";
if($stmt_fetch = mysqli_prepare($link, $sql_fetch)){
    mysqli_stmt_bind_param($stmt_fetch, "s", $selected_date);
    mysqli_stmt_execute($stmt_fetch);
    $result = mysqli_stmt_get_result($stmt_fetch);
    while($row = mysqli_fetch_assoc($result)){
        if($row['meal_type'] == 'Breakfast') $breakfast_items = $row['items'];
        if($row['meal_type'] == 'Lunch') $lunch_items = $row['items'];
        if($row['meal_type'] == 'Dinner') $dinner_items = $row['items'];
    }
    mysqli_stmt_close($stmt_fetch);
}

// --- FETCH FEEDBACK AND RATINGS FOR THE SELECTED DATE ---
$feedback_summary = [];
$all_feedback = [];

// Get summary stats (avg rating, count) for each meal
foreach (['Breakfast', 'Lunch', 'Dinner'] as $meal) {
    $sql = "SELECT AVG(rating) as avg_rating, COUNT(id) as rating_count FROM meal_ratings WHERE meal_date = ? AND meal_type = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "ss", $selected_date, $meal);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $feedback_summary[$meal] = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}

// Get all individual feedback entries for the day
$sql_all = "SELECT r.*, s.first_name, s.last_name 
            FROM meal_ratings r 
            JOIN students s ON r.student_id = s.id 
            WHERE r.meal_date = ? 
            ORDER BY r.meal_type, r.created_at DESC";
if($stmt_all = mysqli_prepare($link, $sql_all)){
    mysqli_stmt_bind_param($stmt_all, "s", $selected_date);
    mysqli_stmt_execute($stmt_all);
    $result = mysqli_stmt_get_result($stmt_all);
    while($row = mysqli_fetch_assoc($result)){
        $all_feedback[] = $row;
    }
    mysqli_stmt_close($stmt_all);
}

mysqli_close($link);
?>
    <title>Mess Menu Management</title>
    <link rel="stylesheet" href="mess_management.css">

    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-success">Mess Menu Management</h1>
            <a href="admin_dashboard.php" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        </div>

        <?php if (!empty($alert_message)): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-center align-items-center">
                <form action="mess_management.php" method="GET" class="d-flex align-items-center">
                    <label for="date-picker" class="form-label me-2 mb-0">Select Date:</label>
                    <input type="date" id="date-picker" name="date" class="form-control me-2" value="<?php echo $selected_date; ?>" style="width: auto;">
                    <button type="submit" class="btn btn-success">View Details</button>
                </form>
            </div>
        </div>

        <p class="h4 mb-3">Editing Menu for: <span class="text-success fw-bold"><?php echo date("l, F j, Y", strtotime($selected_date)); ?></span></p>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white fw-bold"><i class="bi bi-sunrise-fill me-2"></i>Breakfast</div>
                    <div class="card-body">
                        <form action="mess_management.php?date=<?php echo $selected_date; ?>" method="POST">
                            <input type="hidden" name="menu_date" value="<?php echo $selected_date; ?>">
                            <input type="hidden" name="meal_type" value="Breakfast">
                            <div class="mb-3">
                                <label for="breakfast-items" class="form-label">Menu Items (comma-separated)</label>
                                <textarea name="items" id="breakfast-items" class="form-control" rows="5" placeholder="e.g., Idli Sambhar, Upma, Tea"><?php echo htmlspecialchars($breakfast_items); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Update Breakfast</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                 <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark fw-bold"><i class="bi bi-sun-fill me-2"></i>Lunch</div>
                    <div class="card-body">
                        <form action="mess_management.php?date=<?php echo $selected_date; ?>" method="POST">
                            <input type="hidden" name="menu_date" value="<?php echo $selected_date; ?>">
                            <input type="hidden" name="meal_type" value="Lunch">
                            <div class="mb-3">
                                <label for="lunch-items" class="form-label">Menu Items (comma-separated)</label>
                                <textarea name="items" id="lunch-items" class="form-control" rows="5" placeholder="e.g., Dal, Rice, Roti, Salad"><?php echo htmlspecialchars($lunch_items); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Update Lunch</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                 <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold"><i class="bi bi-moon-stars-fill me-2"></i>Dinner</div>
                    <div class="card-body">
                        <form action="mess_management.php?date=<?php echo $selected_date; ?>" method="POST">
                            <input type="hidden" name="menu_date" value="<?php echo $selected_date; ?>">
                            <input type="hidden" name="meal_type" value="Dinner">
                            <div class="mb-3">
                                <label for="dinner-items" class="form-label">Menu Items (comma-separated)</label>
                                <textarea name="items" id="dinner-items" class="form-control" rows="5" placeholder="e.g., Pulav, Raita, Sweet Dish"><?php echo htmlspecialchars($dinner_items); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Update Dinner</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <hr class="my-5">

        <h2 class="h3 mb-3">Student Feedback for <span class="text-success fw-bold"><?php echo date("F j, Y", strtotime($selected_date)); ?></span></h2>

        <div class="row">
            <?php foreach (['Breakfast', 'Lunch', 'Dinner'] as $meal): ?>
            <div class="col-md-4 mb-4">
                <div class="card text-center shadow-sm">
                    <div class="card-header fw-bold"><?php echo $meal; ?> Summary</div>
                    <div class="card-body">
                        <?php if ($feedback_summary[$meal]['rating_count'] > 0): ?>
                            <h5 class="card-title fs-2 text-warning"><?php echo number_format($feedback_summary[$meal]['avg_rating'], 1); ?> / 5 ★</h5>
                            <p class="card-text text-muted">Based on <?php echo $feedback_summary[$meal]['rating_count']; ?> student ratings.</p>
                        <?php else: ?>
                            <p class="card-text text-muted">No ratings submitted for this meal yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-chat-dots-fill me-2"></i>Individual Feedback Submissions</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Meal</th>
                                <th>Rating</th>
                                <th>Taste Issue</th>
                                <th>Quality Issues</th>
                                <th>Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($all_feedback)): ?>
                                <?php foreach ($all_feedback as $fb): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($fb['first_name'] . ' ' . $fb['last_name']); ?></td>
                                        <td><span class="badge bg-success"><?php echo htmlspecialchars($fb['meal_type']); ?></span></td>
                                        <td class="text-warning fw-bold"><?php echo htmlspecialchars($fb['rating']); ?> ★</td>
                                        <td><?php echo htmlspecialchars($fb['taste_issue']); ?></td>
                                        <td><?php echo htmlspecialchars($fb['quality_issues']); ?></td>
                                        <td><?php echo htmlspecialchars($fb['comment']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No detailed feedback was submitted for this date.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>