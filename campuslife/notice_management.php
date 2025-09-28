<?php
// Include the shared admin header
include 'php/admin_header.php';

// --- FORM PROCESSING FOR NOTICE MANAGEMENT ---
$alert_message = '';
$alert_type = '';

// Handle POST request for creating a new notice
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = $_POST['category'];
    $admin_id = $_SESSION['id'];

    if (!empty($title) && !empty($category)) {
        $sql_insert = "INSERT INTO notices (title, content, category, posted_by) VALUES (?, ?, ?, ?)";
        if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "sssi", $title, $content, $category, $admin_id);
            if (mysqli_stmt_execute($stmt_insert)) {
                $alert_message = "Notice posted successfully!";
                $alert_type = 'success';
            } else {
                $alert_message = "Error posting notice. Please try again.";
                $alert_type = 'danger';
            }
            mysqli_stmt_close($stmt_insert);
        }
    } else {
        $alert_message = "Title and Category are required.";
        $alert_type = 'warning';
    }
}

// Handle GET request for deleting a notice
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM notices WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($link, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $delete_id);
        if (mysqli_stmt_execute($stmt_delete)) {
            $alert_message = "Notice deleted successfully!";
            $alert_type = 'success';
        } else {
            $alert_message = "Error deleting notice. Please try again.";
            $alert_type = 'danger';
        }
        mysqli_stmt_close($stmt_delete);
    }
}

// --- FETCH ALL EXISTING NOTICES ---
$all_notices = [];
$sql_fetch = "SELECT id, title, category, created_at FROM notices ORDER BY created_at DESC";
if ($result = mysqli_query($link, $sql_fetch)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $all_notices[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_close($link);
?>
    <title>Notice Management</title>
    <link rel="stylesheet" href="notice_management.css">

    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-success">Notice Management</h1>
            <a href="admin_dashboard.php" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        </div>
        
        <?php if (!empty($alert_message)): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Post a New Notice Form -->
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold bg-success text-white"><i class="bi bi-plus-circle-fill me-2"></i>Post a New Notice</div>
            <div class="card-body">
                <form action="notice_management.php" method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Notice Title</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="e.g., Exam Schedule Released" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content (Optional)</label>
                        <textarea name="content" id="content" class="form-control" rows="4" placeholder="Add a more detailed description if needed."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="" disabled selected>Select a category...</option>
                            <option value="Academic">Academic</option>
                            <option value="Non-Academic">Non-Academic</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Post Notice</button>
                </form>
            </div>
        </div>

        <!-- Existing Notices Table -->
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-list-ul me-2"></i>Existing Notices</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Posted On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($all_notices)): ?>
                                <?php foreach ($all_notices as $notice): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($notice['title']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $notice['category'] == 'Academic' ? 'bg-primary' : 'bg-info'; ?>">
                                                <?php echo htmlspecialchars($notice['category']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date("d M Y, h:i A", strtotime($notice['created_at'])); ?></td>
                                        <td>
                                            <a href="notice_management.php?delete_id=<?php echo $notice['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this notice?');">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No notices found.</td>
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

