<?php
// Include the shared admin header
include 'php/admin_header.php';

// --- GET DASHBOARD STATISTICS ---
$today_date = date("Y-m-d");

// Total Students
$sql_total_students = "SELECT COUNT(id) FROM students";
$total_students = 0;
if ($result = mysqli_query($link, $sql_total_students)) {
    $row = mysqli_fetch_array($result);
    $total_students = $row[0];
    mysqli_free_result($result);
}

// New Signups Today
$sql_new_signups = "SELECT COUNT(id) FROM students WHERE DATE(created_at) = CURDATE()";
$new_signups_today = 0;
if($result = mysqli_query($link, $sql_new_signups)){
    $row = mysqli_fetch_array($result);
    $new_signups_today = $row[0];
    mysqli_free_result($result);
}

// --- GET 'NOT ATTENDING' COUNT FOR TODAY ---
$breakfast_not_attending = 0;
$lunch_not_attending = 0;
$dinner_not_attending = 0;

// Get Breakfast Count
$sql_bf = "SELECT COUNT(id) FROM meal_attendance WHERE meal_date = ? AND meal_type = 'Breakfast' AND status = 'Not Attending'";
if($stmt = mysqli_prepare($link, $sql_bf)){
    mysqli_stmt_bind_param($stmt, "s", $today_date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    $breakfast_not_attending = $count;
    mysqli_stmt_close($stmt);
}
// Get Lunch Count
$sql_ln = "SELECT COUNT(id) FROM meal_attendance WHERE meal_date = ? AND meal_type = 'Lunch' AND status = 'Not Attending'";
if($stmt = mysqli_prepare($link, $sql_ln)){
    mysqli_stmt_bind_param($stmt, "s", $today_date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    $lunch_not_attending = $count;
    mysqli_stmt_close($stmt);
}
// Get Dinner Count
$sql_dn = "SELECT COUNT(id) FROM meal_attendance WHERE meal_date = ? AND meal_type = 'Dinner' AND status = 'Not Attending'";
if($stmt = mysqli_prepare($link, $sql_dn)){
    mysqli_stmt_bind_param($stmt, "s", $today_date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    $dinner_not_attending = $count;
    mysqli_stmt_close($stmt);
}

// Calculate attending students
$breakfast_attending = $total_students - $breakfast_not_attending;
$lunch_attending = $total_students - $lunch_not_attending;
$dinner_attending = $total_students - $dinner_not_attending;

?>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    
    <main class="container-fluid p-4">
        <h1 class="mb-4 fw-bold">Admin Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($header_first_name); ?>! Here's an overview of campus activity.</p>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-success">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Total Students</h6>
                        <p class="fs-4 fw-bold mb-0"><?php echo $total_students; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-primary">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Today's Meal Attendance</h6>
                        <p class="fs-6 mb-1">Breakfast: <span class="fw-bold"><?php echo $breakfast_attending; ?> / <?php echo $total_students; ?></span></p>
                        <p class="fs-6 mb-1">Lunch: <span class="fw-bold"><?php echo $lunch_attending; ?> / <?php echo $total_students; ?></span></p>
                        <p class="fs-6 mb-0">Dinner: <span class="fw-bold"><?php echo $dinner_attending; ?> / <?php echo $total_students; ?></span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Active Events</h6>
                        <p class="fs-4 fw-bold mb-0">0</p>
                    </div>
                </div>
            </div>
             <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-info">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">New Signups Today</h6>
                        <p class="fs-4 fw-bold mb-0"><?php echo $new_signups_today; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Recent Activity
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Mess menu for Tomorrow was updated. <span class="text-muted float-end">1h ago</span></li>
                            <li class="list-group-item">New event created: "Cultural Fest Opening". <span class="text-muted float-end">3h ago</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card h-100 shadow-sm">
                     <div class="card-header fw-bold">
                        <i class="bi bi-lightning-charge-fill me-2"></i>Quick Actions
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                             <a href="event_management.php" class="btn btn-success btn-lg"><i class="bi bi-calendar-plus-fill me-2"></i>Add New Event</a>
                             <a href="mess_management.php" class="btn btn-outline-secondary"><i class="bi bi-pencil-square me-2"></i>Update Today's Menu</a>
                             <a href="#" class="btn btn-outline-secondary"><i class="bi bi-person-plus-fill me-2"></i>Add New Student</a>
                             <a href="notice_management.php" class="btn btn-outline-secondary"><i class="bi bi-bell-fill me-2"></i>Send Campus Notification</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
<?php
// Close the connection
if(isset($link)){ mysqli_close($link); }
?>