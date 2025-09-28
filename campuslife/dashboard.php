<?php 
// This includes the shared header with all the correct links and profile modal.
include 'php/student_header.php'; 

// --- FETCH LIVE MENU FOR TODAY ---
$today = date("Y-m-d");
$breakfast_items = "Not set for today";
$lunch_items = "Not set for today";
$dinner_items = "Not set for today";

// Fetch Breakfast, Lunch, Dinner menus
$sql_bf = "SELECT items FROM mess_menu WHERE menu_date = ? AND meal_type = 'Breakfast'";
if($stmt_bf = mysqli_prepare($link, $sql_bf)){ mysqli_stmt_bind_param($stmt_bf, "s", $today); if(mysqli_stmt_execute($stmt_bf)){ $result = mysqli_stmt_get_result($stmt_bf); if(mysqli_num_rows($result) == 1){ $row = mysqli_fetch_assoc($result); $breakfast_items = htmlspecialchars($row['items']); } } mysqli_stmt_close($stmt_bf); }
$sql_lunch = "SELECT items FROM mess_menu WHERE menu_date = ? AND meal_type = 'Lunch'";
if($stmt_lunch = mysqli_prepare($link, $sql_lunch)){ mysqli_stmt_bind_param($stmt_lunch, "s", $today); if(mysqli_stmt_execute($stmt_lunch)){ $result = mysqli_stmt_get_result($stmt_lunch); if(mysqli_num_rows($result) == 1){ $row = mysqli_fetch_assoc($result); $lunch_items = htmlspecialchars($row['items']); } } mysqli_stmt_close($stmt_lunch); }
$sql_dinner = "SELECT items FROM mess_menu WHERE menu_date = ? AND meal_type = 'Dinner'";
if($stmt_dinner = mysqli_prepare($link, $sql_dinner)){ mysqli_stmt_bind_param($stmt_dinner, "s", $today); if(mysqli_stmt_execute($stmt_dinner)){ $result = mysqli_stmt_get_result($stmt_dinner); if(mysqli_num_rows($result) == 1){ $row = mysqli_fetch_assoc($result); $dinner_items = htmlspecialchars($row['items']); } } mysqli_stmt_close($stmt_dinner); }

// --- FETCH RECENT NOTICES ---
$academic_notices = [];
$non_academic_notices = [];
$sql_academic = "SELECT title FROM notices WHERE category = 'Academic' ORDER BY created_at DESC LIMIT 5";
if($result_ac = mysqli_query($link, $sql_academic)){ while($row = mysqli_fetch_assoc($result_ac)){ $academic_notices[] = $row; } }
$sql_non_academic = "SELECT title FROM notices WHERE category = 'Non-Academic' ORDER BY created_at DESC LIMIT 5";
if($result_non_ac = mysqli_query($link, $sql_non_academic)){ while($row = mysqli_fetch_assoc($result_non_ac)){ $non_academic_notices[] = $row; } }

// --- FETCH THIS WEEK'S EVENTS ---
$weeks_events = [];
$sql_weeks_events = "SELECT title, category, event_datetime FROM events WHERE YEARWEEK(event_datetime, 1) = YEARWEEK(CURDATE(), 1) ORDER BY event_datetime ASC LIMIT 4";
if($result_events = mysqli_query($link, $sql_weeks_events)){ while($row = mysqli_fetch_assoc($result_events)){ $weeks_events[] = $row; } }

// --- FETCH LATEST MARKETPLACE ITEMS ---
$latest_items = [];
$sql_latest_items = "SELECT item_name, item_type FROM student_items ORDER BY created_at DESC LIMIT 4";
if($result_items = mysqli_query($link, $sql_latest_items)){
    while($row = mysqli_fetch_assoc($result_items)){
        $latest_items[] = $row;
    }
}
?>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="dash.css">

    <div class="" id="body">
        <div class="" id="body1">
            <div class="d-flex flex-column justify-content-center" id="info1">
                <p class="fw-bold fs-2 ms-5" id="p1">Good morning, <?php echo htmlspecialchars($header_first_name); ?>! 👋</p>
                <p class="text-secondary ms-5" id="p2">Here's what's happening on campus today</p>
            </div>
            <div class="" id="info2">
                <div class="b1 rounded-4 border-success" id="b">
                     <div class="v d-flex justify-content-center align-items-center">
                        <p class="fw-bold fs-4 text-center mt-4 border-bottom border-success rounded-4 px-3 py-2"><i
                                class="bi bi-fork-knife text-success"></i> Today's
                            Meals</p>
                    </div>
                     <div class="i d-flex flex-column justify-content-evenly px-4">
                        <div>
                            <p class="fw-bold text-success mb-1">Breakfast</p>
                            <p class="text-secondary" style="font-size: 16px;"><?php echo $breakfast_items; ?></p>
                        </div>
                         <div>
                            <p class="fw-bold text-success mb-1">Lunch</p>
                            <p class="text-secondary" style="font-size: 16px;"><?php echo $lunch_items; ?></p>
                        </div>
                         <div>
                            <p class="fw-bold text-success mb-1">Dinner</p>
                            <p class="text-secondary" style="font-size: 16px;"><?php echo $dinner_items; ?></p>
                        </div>
                        <a href="mess.php" class="btn btn-success container">View Full Menu & Rate</a>
                    </div>
                </div>
                <div class="b2 rounded-4 border-success" id="b">
                    <div class="k">
                        <p class="fw-bold fs-4 text-center mt-2 border-bottom border-success rounded-4 px-3 py-2"><i
                                class="bi bi-stopwatch text-success"></i> Recent
                            Activity</p>
                    </div>
                    <div class="a d-flex flex-column justify-content-evenly">
                        <div class="d-flex container d-flex justify-content-center align-items-center">
                            <div class="text-success fs-4 d-flex align-items-center justify-content-center" id="a1"><i
                                    class="bi bi-star-fill"></i></div>
                            <div class="" id="a2">
                                <p class="fs-6 fw-bold">Rated Lunch<br><span class="text-secondary fw-light fs-6">2
                                        hours ago</span></p>
                            </div>
                        </div>
                        <div class="d-flex container d-flex justify-content-center align-items-center">
                            <div class=" d-flex align-items-center justify-content-center text-success fs-4" id="a1"><i
                                    class="bi bi-calendar-event"></i></div>
                            <div class="" id="a2">
                                <p class="fs-6 fw-bold">Registered for Event<br><span
                                        class="text-secondary fw-light fs-6">1 day ago</span></p>
                            </div>
                        </div>
                        <div class="d-flex container d-flex justify-content-center align-items-center">
                            <div class=" d-flex align-items-center justify-content-center text-success fs-4" id="a1"><i
                                    class="bi bi-shop"></i></div>
                            <div class="" id="a2">
                                <p class="fs-6 fw-bold">Bought Textbook<br><span class="text-secondary fw-light fs-6">3
                                        days ago</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="b3 rounded-4 border-success" id="b">
                    <div class="s">
                        <p class="fw-bold fs-4 text-center mt-2 border-bottom border-success rounded-4 px-3 py-2"><i
                                class="bi bi-graph-up-arrow text-success"></i> Campus Insights</p>
                    </div>
                    <div class="h container d-flex justify-content-between">
                        <div class="h1 fs-6 mt-4">
                            <p>Mess Attendance</p>
                            <p>Active Events</p>
                            <p>New Posts</p>
                            <p>Online Students</p>
                        </div>
                        <div class="h2 fs-6 text-success mt-4">
                            <p>78%</p>
                            <p>12</p>
                            <p>24</p>
                            <p>156</p>
                        </div>
                    </div>
                </div>
                <div class="b4 rounded-4 border-success" id="b">
                    <div class="p">
                        <p class="fw-bold fs-4 text-center mt-2 border-bottom border-success rounded-4 px-3 py-2"><i
                                class="bi bi-calendar-event text-success"></i> Week's Events</p>
                    </div>
                    <div class="r d-flex flex-column justify-content-evenly container">
                        <?php if (!empty($weeks_events)): ?>
                            <?php foreach ($weeks_events as $event): ?>
                                <div class="r1 d-flex">
                                    <div class="h-100 w-75">
                                        <p class="text-success"><?php echo htmlspecialchars($event['title']); ?><br><span class="fs-6 text-dark"><?php echo htmlspecialchars($event['category']); ?></span></p>
                                    </div>
                                    <div class="h-100 w-25">
                                        <p class="fs-5 text-center"><?php echo date("jS", strtotime($event['event_datetime'])); ?><br><span class="r12"><?php echo strtoupper(date("M Y", strtotime($event['event_datetime']))); ?></span></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted mt-4">
                                <p>No events scheduled for this week.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="b5 rounded-4 border-success" id="b">
                    <div class="t">
                        <p class="fw-bold fs-4 text-center mt-2 border-bottom border-success rounded-4 px-3 py-2"><i class="bi bi-shop text-success"></i> Let's Exchange</p>
                    </div>
                    <div class="u d-flex flex-column justify-content-evenly container">
                        <?php if (!empty($latest_items)): ?>
                            <?php foreach($latest_items as $item): ?>
                                <div class="u1 d-flex">
                                    <div class="h-100 w-50">
                                        <p class="text-success"><?php echo htmlspecialchars($item['item_name']); ?></p>
                                    </div>
                                    <div class="h-100 w-50">
                                        <p class="fs-6 text-center border border-1 border-success rounded-4 p-1"><?php echo htmlspecialchars($item['item_type']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center text-muted">No student items posted yet.</p>
                        <?php endif; ?>
                    </div>
                     <div class="d-flex justify-content-center mb-3">
                        <a href="marketplace.php" class="btn btn-success btn-sm">View All Items</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-start border-success rounded-4" id="body2">
            <div class="" id="body21">
                <p class="fs-2 fw-bold border-bottom border-success px-3 py-2 rounded-4"><i
                        class="bi bi-bell text-success"></i> <span class="text-success fw-bold">R</span>ecent <span
                        class="text-success fw-bold">U</span>pdates</p>
            </div>
            <div class="" id="body22">
                <div class="" id="ram">
                    <p class=" fw-bold fs-4 border-bottom border-success px-3 py-2 rounded-4"><i
                            class="bi bi-mortarboard-fill text-success fs-3"></i>&nbsp; Academic</p>
                </div>
                <div class="" id="ram2">
                    <?php if (!empty($academic_notices)): ?>
                        <?php foreach($academic_notices as $notice): ?>
                            <p><i class="bi bi-pin text-success"></i> <?php echo htmlspecialchars($notice['title']); ?></p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted ms-3">No new academic notices.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="" id="body23">
                <div class="" id="ram3">
                    <p class=" fw-bold fs-4 border-bottom border-success px-3 py-2 rounded-4"><i
                            class="bi bi-building-fill text-success fs-3"></i>&nbsp; Non-Academic</p>
                </div>
                <div class="" id="ram4">
                     <?php if (!empty($non_academic_notices)): ?>
                        <?php foreach($non_academic_notices as $notice): ?>
                            <p><i class="bi bi-pin text-success"></i> <?php echo htmlspecialchars($notice['title']); ?></p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted ms-3">No new non-academic notices.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>