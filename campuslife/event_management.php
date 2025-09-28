<?php
// Include the shared admin header
include 'php/admin_header.php';

$alert_message = ""; // To store success or error messages

// --- HANDLE POST REQUEST (CREATE NEW EVENT) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_event'])) {
    // Sanitize and validate inputs
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $venue = trim($_POST['venue']);
    $event_datetime = trim($_POST['event_datetime']);
    $max_attendees = (int)$_POST['max_attendees'];
    $category = trim($_POST['category']);
    $created_by = $_SESSION['id'];

    // Basic validation
    if (!empty($title) && !empty($description) && !empty($venue) && !empty($event_datetime) && $max_attendees > 0 && !empty($category)) {
        $sql_insert = "INSERT INTO events (title, description, venue, event_datetime, max_attendees, category, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)";

        if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "ssssisi", $title, $description, $venue, $event_datetime, $max_attendees, $category, $created_by);

            if (mysqli_stmt_execute($stmt_insert)) {
                $alert_message = "<div class='alert alert-success'>Event posted successfully!</div>";
            } else {
                $alert_message = "<div class='alert alert-danger'>Error: Could not execute the query. " . mysqli_error($link) . "</div>";
            }
            mysqli_stmt_close($stmt_insert);
        }
    } else {
        $alert_message = "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    }
}


// --- HANDLE GET REQUEST (DELETE EVENT) ---
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $sql_delete = "DELETE FROM events WHERE id = ?";
    if($stmt_delete = mysqli_prepare($link, $sql_delete)){
        mysqli_stmt_bind_param($stmt_delete, "i", $delete_id);
        if(mysqli_stmt_execute($stmt_delete)){
             $alert_message = "<div class='alert alert-success'>Event deleted successfully!</div>";
        } else {
             $alert_message = "<div class='alert alert-danger'>Error deleting event.</div>";
        }
        mysqli_stmt_close($stmt_delete);
    }
}


// --- FETCH ALL EXISTING EVENTS TO DISPLAY ---
$events = [];
$sql_fetch = "SELECT id, title, event_datetime, venue, category FROM events ORDER BY event_datetime DESC";
if ($result = mysqli_query($link, $sql_fetch)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = $row;
    }
    mysqli_free_result($result);
}

// Close the connection at the end of the script
mysqli_close($link);
?>
    <title>Event Management</title>
    <link rel="stylesheet" href="event_management.css">

    <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0 fw-bold">Campus Event Management</h1>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <?php echo $alert_message; // Display success or error messages here ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold fs-5 bg-success text-white">
                <i class="bi bi-calendar-plus-fill me-2"></i>Post a New Event
            </div>
            <div class="card-body">
                <form action="event_management.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="e.g., Tech Innovation Hackathon" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="venue" class="form-label">Venue</label>
                            <input type="text" class="form-control" id="venue" name="venue" placeholder="e.g., Computer Science Building" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="event_datetime" class="form-label">Date and Time</label>
                            <input type="datetime-local" class="form-control" id="event_datetime" name="event_datetime" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="max_attendees" class="form-label">Max Attendees</label>
                            <input type="number" class="form-control" id="max_attendees" name="max_attendees" placeholder="e.g., 150" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" placeholder="e.g., hackathon, workshop, cultural" required>
                        </div>
                    </div>
                    <button type="submit" name="post_event" class="btn btn-success">Post Event</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-bold fs-5">
                <i class="bi bi-calendar-event me-2"></i>Existing Events
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date & Time</th>
                                <th>Venue</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($events)): ?>
                                <?php foreach ($events as $event): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                                        <td><?php echo date("D, M j, Y, g:i A", strtotime($event['event_datetime'])); ?></td>
                                        <td><?php echo htmlspecialchars($event['venue']); ?></td>
                                        <td><span class="badge bg-success"><?php echo htmlspecialchars($event['category']); ?></span></td>
                                        <td>
                                            <a href="event_management.php?delete_id=<?php echo $event['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?');">
                                                <i class="bi bi-trash-fill"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No events found.</td>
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