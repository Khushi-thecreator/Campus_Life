<?php
// Initialize the session
session_start();

// Check if the user is logged in and is a student, if not then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'student') {
    header("location: login.html");
    exit;
}

// Include config file - this check ensures it's not included again on pages that already have it.
if(!isset($link)){
    require_once "config.php";
}

// --- FETCH LOGGED-IN STUDENT'S DETAILS FOR THE HEADER ---
$sql_header = "SELECT first_name, last_name, middle_name, email, gr_number, enrollment_number, department, created_at FROM students WHERE id = ?";
$header_first_name = $header_last_name = $header_middle_name = $header_email = $header_gr = $header_en = $header_dept = $header_joined = "";
$header_full_name = "";

if ($stmt_header = mysqli_prepare($link, $sql_header)) {
    mysqli_stmt_bind_param($stmt_header, "i", $_SESSION["id"]);
    if (mysqli_stmt_execute($stmt_header)) {
        mysqli_stmt_store_result($stmt_header);
        if (mysqli_stmt_num_rows($stmt_header) == 1) {
            mysqli_stmt_bind_result($stmt_header, $header_first_name, $header_last_name, $header_middle_name, $header_email, $header_gr, $header_en, $header_dept, $header_joined);
            mysqli_stmt_fetch($stmt_header);
            $header_full_name = htmlspecialchars($header_first_name) . " " . htmlspecialchars($header_middle_name) . " " . htmlspecialchars($header_last_name);
        }
    }
    mysqli_stmt_close($stmt_header);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="header.css">
</head>
<body>
    <header class="border-bottom border-1 border-success rounded-4">
        <div class="a">
            <div class="logo"></div>
            <div class="name">
                <a href="dashboard.php" class="text-decoration-none fw-bold text-success">CampusLife</a>
            </div>
        </div>
        <div class="nav">
            <a href="dashboard.php" class="text-success" id="hover"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="mess.php" class="text-success" id="hover"><i class="bi bi-fork-knife"></i> Mess</a>
            <a href="event.php" class="text-success" id="hover"><i class="bi bi-calendar-event"></i> Events</a>
            <a href="marketplace.php" class="text-success" id="hover"><i class="bi bi-shop"></i> Marketplace</a>
            <a href="notice_board.php" class="text-success" id="hover"><i class="bi bi-pin-angle-fill"></i> Notice Board</a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#profileModal">
                <i class="bi bi-person-fill"></i> Profile
            </button>
        </div>
    </header>

    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border border-success" id="bodymodal" style="border-radius: 30px; box-shadow: 10px 20px 40px;">
                <div class="modal-header">
                    <div class="d-flex align-items-center">
                        <img src="https://placehold.co/100x100/28a745/white?text=<?php echo strtoupper(substr($header_first_name, 0, 1)); ?>" alt="Profile"
                            class=" rounded-circle me-2 w-25 h-25 border border-success">
                        <h5 class="modal-title fs-2 fw-bold" id="profileModalLabel"><?php echo $header_full_name; ?></h5>
                    </div>
                    <button type="button" class="btn-close mb-5 me-2 mt-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($header_email); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($header_dept); ?></p>
                    <p><strong>G.R No.:</strong> <?php echo htmlspecialchars($header_gr); ?></p>
                    <p><strong>En No.:</strong> <?php echo htmlspecialchars($header_en); ?></p>
                    <p><strong>Joined:</strong> <?php echo date("M Y", strtotime($header_joined)); ?></p>
                </div>
                <div class="modal-footer">
                    <a href="php/logout.php" class="btn btn-success rounded-4">Sign Out</a>
                </div>
            </div>
        </div>
    </div>