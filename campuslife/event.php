<?php
// Include the shared student header
include 'php/student_header.php';

$alert_message = ""; // To store success or error messages
$student_id = $_SESSION['id'];

// --- HANDLE POST REQUEST (REGISTER OR UNREGISTER FOR AN EVENT) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- HANDLE REGISTRATION ---
    if (isset($_POST['register_event'])) {
        $event_id = (int)$_POST['event_id'];

        // First, check if the event is already full
        $sql_check_full = "SELECT max_attendees, (SELECT COUNT(*) FROM event_registrations WHERE event_id = ?) AS current_registrations FROM events WHERE id = ?";
        if ($stmt_check = mysqli_prepare($link, $sql_check_full)) {
            mysqli_stmt_bind_param($stmt_check, "ii", $event_id, $event_id);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);
            $event_details = mysqli_fetch_assoc($result_check);

            if ($event_details['current_registrations'] < $event_details['max_attendees']) {
                // Event is not full, proceed with registration
                $sql_register = "INSERT INTO event_registrations (student_id, event_id) VALUES (?, ?)";
                if ($stmt_register = mysqli_prepare($link, $sql_register)) {
                    mysqli_stmt_bind_param($stmt_register, "ii", $student_id, $event_id);
                    mysqli_stmt_execute($stmt_register);
                    mysqli_stmt_close($stmt_register);
                }
            }
        }
        mysqli_stmt_close($stmt_check);
    }
    // --- HANDLE UN-REGISTRATION ---
    elseif (isset($_POST['unregister_event'])) {
        $event_id = (int)$_POST['event_id'];
        $sql_unregister = "DELETE FROM event_registrations WHERE student_id = ? AND event_id = ?";
        if ($stmt_unregister = mysqli_prepare($link, $sql_unregister)) {
            mysqli_stmt_bind_param($stmt_unregister, "ii", $student_id, $event_id);
            mysqli_stmt_execute($stmt_unregister);
            mysqli_stmt_close($stmt_unregister);
        }
    }
    // Redirect to the same page to prevent form resubmission on refresh
    header("Location: event.php");
    exit();
}


// --- FETCH ALL UPCOMING EVENTS AND REGISTRATION DATA FOR THE CURRENT STUDENT ---
$events = [];
// This complex query fetches all necessary data in one go for efficiency
$sql_fetch = "
    SELECT 
        e.id, e.title, e.description, e.event_datetime, e.venue, e.max_attendees, e.category,
        (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) as registered_count,
        EXISTS(SELECT 1 FROM event_registrations er_user WHERE er_user.event_id = e.id AND er_user.student_id = ?) as is_user_registered
    FROM events e
    WHERE e.event_datetime >= NOW() 
    ORDER BY e.event_datetime ASC
";

if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
    mysqli_stmt_bind_param($stmt_fetch, "i", $student_id);
    if (mysqli_stmt_execute($stmt_fetch)) {
        $result = mysqli_stmt_get_result($stmt_fetch);
        while ($row = mysqli_fetch_assoc($result)) {
            $events[] = $row;
        }
    }
    mysqli_stmt_close($stmt_fetch);
}
?>
    <title>Events</title>
    <link rel="stylesheet" href="event.css">

    <div class="" id="body">
        <div class="container " id="b1">
            <p class="fs-2 fw-bold text-success mt-3 ">Campus Events</p>
            <p class="fs-6 fw-light text-secondary border-bottom border-success border-2 px-4 py-2 rounded-4">Discover
                and participate in campus activities</p>
        </div>
        <div class="container" id="b2">
            
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <div class="border border-success border-2 rounded-4 fs-6 container" id="b21">
                        <p class="fs-4 text-center fw-bold text-success"><?php echo htmlspecialchars($event['title']); ?></p>
                        <p class="text-secondary"><?php echo htmlspecialchars($event['description']); ?></p>
                        <p class="text-secondary"><i class="bi bi-calendar4"></i> <?php echo date("D, M j, Y @ g:i A", strtotime($event['event_datetime'])); ?></p>
                        <p class="text-secondary"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['venue']); ?></p>
                        <p class="text-secondary"><i class="bi bi-people"></i> <?php echo htmlspecialchars($event['registered_count']); ?>/<?php echo htmlspecialchars($event['max_attendees']); ?> registered</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-light bg-success border border-2 border-success rounded-4 px-2 mb-0"><?php echo htmlspecialchars($event['category']); ?></p>
                            
                            <form action="event.php" method="POST" class="d-inline">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <?php
                                    // Logic to display the correct button
                                    if ($event['registered_count'] >= $event['max_attendees'] && !$event['is_user_registered']) {
                                        // Event is full and user is not registered
                                        echo '<button type="button" class="btn btn-secondary" disabled>Full</button>';
                                    } elseif ($event['is_user_registered']) {
                                        // User is already registered
                                        echo '<button type="submit" name="unregister_event" class="btn btn-danger">Unregister</button>';
                                    } else {
                                        // User can register
                                        echo '<button type="submit" name="register_event" class="btn btn-success"><i class="bi bi-box-arrow-up-right"></i> Register</button>';
                                    }
                                ?>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center mt-5">
                    <p class="fs-4 text-muted">No upcoming events found. Please check back later!</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>

