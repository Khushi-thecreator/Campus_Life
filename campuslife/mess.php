<?php
// Include the shared student header
include 'php/student_header.php';

// --- INITIALIZE VARIABLES ---
$current_time = date("H:i");
$today_date = date("Y-m-d");
$alert_message = "";
$alert_type = "";
$student_id = $_SESSION['id'];

// --- HANDLE MEAL ATTENDANCE FORM ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_attendance'])) {
    $meal_type = $_POST['meal_type'];
    $new_status = $_POST['new_status'];
    
    $cutoff_times = ['Breakfast' => '05:00', 'Lunch' => '10:00', 'Dinner' => '17:00'];
    $deadline = $cutoff_times[$meal_type];

    if ($current_time < $deadline) {
        if ($new_status == 'Not Attending') {
            $sql = "INSERT INTO meal_attendance (student_id, meal_date, meal_type, status) VALUES (?, ?, ?, 'Not Attending') ON DUPLICATE KEY UPDATE status = 'Not Attending'";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "iss", $student_id, $today_date, $meal_type);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $sql = "DELETE FROM meal_attendance WHERE student_id = ? AND meal_date = ? AND meal_type = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "iss", $student_id, $today_date, $meal_type);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
        $alert_message = $meal_type . " attendance updated successfully!";
        $alert_type = 'success';
    } else {
        $alert_message = "Sorry, the deadline to update attendance for " . strtolower($meal_type) . " has passed.";
        $alert_type = 'danger';
    }
}

// --- HANDLE RATING & FEEDBACK FORM ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_rating'])) {
    $meal_type = $_POST['meal_type'];
    $rating = (int)$_POST['rating'];
    $taste_issue = $_POST['taste_issue'];
    $comment = trim($_POST['comment']);
    
    $quality_issues = isset($_POST['quality_issues']) ? implode(', ', $_POST['quality_issues']) : '';

    if ($rating >= 1 && $rating <= 5) {
        $sql = "INSERT INTO meal_ratings (student_id, meal_date, meal_type, rating, taste_issue, quality_issues, comment) VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE rating=VALUES(rating), taste_issue=VALUES(taste_issue), quality_issues=VALUES(quality_issues), comment=VALUES(comment)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ississs", $student_id, $today_date, $meal_type, $rating, $taste_issue, $quality_issues, $comment);
            if(mysqli_stmt_execute($stmt)){
                $alert_message = "Thank you! Your feedback for " . $meal_type . " has been submitted.";
                $alert_type = 'success';
            } else {
                $alert_message = "Error submitting feedback. Please try again.";
                $alert_type = 'danger';
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $alert_message = "Please select a valid rating between 1 and 5.";
        $alert_type = 'warning';
    }
}

// --- FETCH DATA FOR DISPLAY ---
function get_meal_data($link, $student_id, $date, $meal_type) {
    $data = ['items' => 'Not set for today', 'status' => 'Attending'];
    $sql_menu = "SELECT items FROM mess_menu WHERE menu_date = ? AND meal_type = ?";
    if ($stmt_menu = mysqli_prepare($link, $sql_menu)) {
        mysqli_stmt_bind_param($stmt_menu, "ss", $date, $meal_type);
        mysqli_stmt_execute($stmt_menu);
        $result = mysqli_stmt_get_result($stmt_menu);
        if ($row = mysqli_fetch_assoc($result)) {
            $data['items'] = htmlspecialchars($row['items']);
        }
        mysqli_stmt_close($stmt_menu);
    }
    $sql_status = "SELECT status FROM meal_attendance WHERE student_id = ? AND meal_date = ? AND meal_type = ?";
    if ($stmt_status = mysqli_prepare($link, $sql_status)) {
        mysqli_stmt_bind_param($stmt_status, "iss", $student_id, $date, $meal_type);
        mysqli_stmt_execute($stmt_status);
        $result = mysqli_stmt_get_result($stmt_status);
        if ($row = mysqli_fetch_assoc($result)) {
            $data['status'] = $row['status'];
        }
        mysqli_stmt_close($stmt_status);
    }
    return $data;
}

$breakfast = get_meal_data($link, $student_id, $today_date, 'Breakfast');
$lunch = get_meal_data($link, $student_id, $today_date, 'Lunch');
$dinner = get_meal_data($link, $student_id, $today_date, 'Dinner');

// --- FETCH RECENT FEEDBACK ---
$recent_feedback = [];
$sql_feedback = "SELECT r.meal_type, r.rating, r.comment, s.first_name FROM meal_ratings r JOIN students s ON r.student_id = s.id ORDER BY r.created_at DESC LIMIT 5";
if($result = mysqli_query($link, $sql_feedback)){
    while($row = mysqli_fetch_assoc($result)){
        $recent_feedback[] = $row;
    }
}
?>
    <title>Mess</title>
    <link rel="stylesheet" href="mess.css">

    <div class="container" id="body">
        <div class="" id="body1">
             <div class="" id="a">
                <p class="fs-1 fw-bold mt-5"> <span class="text-success">M</span>ess <span
                        class="text-success">M</span>anagement</p>
                <p class="fs-5 text-secondary">Manage your meals, rate food, and reduce waste</p>
            </div>
            <div class="d-flex justify-content-end align-items-center" id="b"></div>
        </div>
        <div class="container py-5" id="body2">
            <?php if (!empty($alert_message)): ?>
                <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $alert_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="row text-center">
                <div class="col-md-4"><div class="box fw-light border border-success border-2 active" onclick="showContent('today')">Today's Menu</div></div>
                <div class="col-md-4"><div class="box fw-light border border-success border-2" onclick="showContent('weekly')">Weekly Menu</div></div>
                <div class="col-md-4"><div class="box fw-light border border-success border-2" onclick="showContent('feedback')">Feedback & Ratings</div></div>
            </div>
            <div id="content-container" class="mt-4">
                <div id="today-content" class="content-section">
                     <div class="d-flex gap-4">
                        <div class="border border-success border-2 container rounded-4 p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0"><i class="bi bi-stopwatch text-success"></i> Breakfast <br> <span class="fs-6 text-secondary">7:00am - 10:00am</span></p>
                                    <small class="text-danger fst-italic">Deadline: 5:00 AM</small>
                                </div>
                                <?php if ($current_time < '05:00'): ?>
                                    <form action="mess.php" method="POST" class="d-inline">
                                        <input type="hidden" name="meal_type" value="Breakfast">
                                        <input type="hidden" name="update_attendance" value="1">
                                        <?php if ($breakfast['status'] == 'Not Attending'): ?>
                                            <button type="submit" name="new_status" value="Attending" class="btn btn-success">I'll be Attending</button>
                                        <?php else: ?>
                                            <button type="submit" name="new_status" value="Not Attending" class="btn btn-light">Not Attending</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Deadline Passed</span>
                                <?php endif; ?>
                            </div>
                            <hr>
                            <p class="text-start text-success fw-bold">Today's Items</p>
                            <ul class="text-start">
                                <?php foreach(explode(',', $breakfast['items']) as $item): echo '<li>'.trim($item).'</li>'; endforeach; ?>
                            </ul>
                        </div>
                        <div class="border border-success border-2 container rounded-4 p-3">
                             <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0"><i class="bi bi-stopwatch text-success"></i> Lunch <br> <span class="fs-6 text-secondary">12:00pm - 3:00pm</span></p>
                                    <small class="text-danger fst-italic">Deadline: 10:00 AM</small>
                                </div>
                                <?php if ($current_time < '10:00'): ?>
                                    <form action="mess.php" method="POST" class="d-inline">
                                        <input type="hidden" name="meal_type" value="Lunch">
                                        <input type="hidden" name="update_attendance" value="1">
                                        <?php if ($lunch['status'] == 'Not Attending'): ?>
                                            <button type="submit" name="new_status" value="Attending" class="btn btn-success">I'll be Attending</button>
                                        <?php else: ?>
                                            <button type="submit" name="new_status" value="Not Attending" class="btn btn-light">Not Attending</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Deadline Passed</span>
                                <?php endif; ?>
                            </div>
                            <hr>
                            <p class="text-start text-success fw-bold">Today's Items</p>
                            <ul class="text-start">
                                <?php foreach(explode(',', $lunch['items']) as $item): echo '<li>'.trim($item).'</li>'; endforeach; ?>
                            </ul>
                        </div>
                        <div class="border border-success border-2 container rounded-4 p-3">
                             <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0"><i class="bi bi-stopwatch text-success"></i> Dinner <br> <span class="fs-6 text-secondary">7:00pm - 10:00pm</span></p>
                                    <small class="text-danger fst-italic">Deadline: 5:00 PM</small>
                                </div>
                                <?php if ($current_time < '17:00'): ?>
                                    <form action="mess.php" method="POST" class="d-inline">
                                        <input type="hidden" name="meal_type" value="Dinner">
                                        <input type="hidden" name="update_attendance" value="1">
                                        <?php if ($dinner['status'] == 'Not Attending'): ?>
                                            <button type="submit" name="new_status" value="Attending" class="btn btn-success">I'll be Attending</button>
                                        <?php else: ?>
                                            <button type="submit" name="new_status" value="Not Attending" class="btn btn-light">Not Attending</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Deadline Passed</span>
                                <?php endif; ?>
                            </div>
                            <hr>
                            <p class="text-start text-success fw-bold">Today's Items</p>
                            <ul class="text-start">
                               <?php foreach(explode(',', $dinner['items']) as $item): echo '<li>'.trim($item).'</li>'; endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="weekly-content" class="content-section" style="display: none;">
                    <h3 class="text-center mb-4">Permanent Weekly Menu</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Day</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">Monday</td>
                                    <td>Aloo Paratha, Curd</td>
                                    <td>Rajma, Rice, Roti, Salad</td>
                                    <td>Paneer Butter Masala, Roti</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tuesday</td>
                                    <td>Poha, Jalebi</td>
                                    <td>Dal Tadka, Rice, Bhindi Fry</td>
                                    <td>Veg Biryani, Raita</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Wednesday</td>
                                    <td>Idli, Sambhar</td>
                                    <td>Chole, Bhature, Salad</td>
                                    <td>Kadhi, Rice, Aloo Sabji</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Thursday</td>
                                    <td>Masala Dosa</td>
                                    <td>Dal Makhani, Rice, Roti</td>
                                    <td>Mix Veg, Roti</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Friday</td>
                                    <td>Upma, Tea/Coffee</td>
                                    <td>Sambhar, Rice, Papad</td>
                                    <td>Pav Bhaji</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Saturday</td>
                                    <td>Bread Butter, Omelette</td>
                                    <td>Kadi Pakoda, Rice, Roti</td>
                                    <td>Manchurian, Fried Rice</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Sunday</td>
                                    <td>Puri, Sabji</td>
                                    <td>Special Thali</td>
                                    <td>Khichdi, Curd</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="feedback-content" class="content-section" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-success text-white fw-bold">Submit Feedback for Today's Meals</div>
                                <div class="card-body">
                                    <form action="mess.php" method="POST">
                                        <div class="mb-3">
                                            <label for="meal_type" class="form-label">Select Meal</label>
                                            <select name="meal_type" id="meal_type" class="form-select" required>
                                                <option value="" disabled selected>-- Choose a meal --</option>
                                                <option value="Breakfast">Breakfast</option>
                                                <option value="Lunch">Lunch</option>
                                                <option value="Dinner">Dinner</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Overall Rating (1=Poor, 5=Excellent)</label>
                                            <div class="d-flex">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>" required>
                                                    <label class="form-check-label" for="rating<?php echo $i; ?>"><?php echo $i; ?> ★</label>
                                                </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="taste_issue" class="form-label">Taste Feedback</label>
                                            <select name="taste_issue" id="taste_issue" class="form-select">
                                                <option value="Good">Good</option>
                                                <option value="Too Spicy">Too Spicy</option>
                                                <option value="Too Sweet">Too Sweet</option>
                                                <option value="Too Salty">Too Salty</option>
                                                <option value="Bland">Bland</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Quality Issues (if any)</label>
                                            <div>
                                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="quality_issues[]" value="Undercooked" id="cb1"><label class="form-check-label" for="cb1">Undercooked</label></div>
                                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="quality_issues[]" value="Overcooked" id="cb2"><label class="form-check-label" for="cb2">Overcooked</label></div>
                                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="quality_issues[]" value="Cold" id="cb3"><label class="form-check-label" for="cb3">Cold</label></div>
                                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="quality_issues[]" value="Stale" id="cb4"><label class="form-check-label" for="cb4">Stale</label></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">Additional Comments</label>
                                            <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="Tell us what you think..."></textarea>
                                        </div>
                                        <button type="submit" name="submit_rating" class="btn btn-success">Submit Feedback</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-header fw-bold">Recent Feedback</div>
                                <div class="card-body">
                                    <?php if (!empty($recent_feedback)): ?>
                                        <ul class="list-group list-group-flush">
                                        <?php foreach ($recent_feedback as $feedback): ?>
                                            <li class="list-group-item">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($feedback['first_name']); ?> on <?php echo htmlspecialchars($feedback['meal_type']); ?></h6>
                                                    <small class="text-warning"><?php echo str_repeat('★', $feedback['rating']) . str_repeat('☆', 5 - $feedback['rating']); ?></small>
                                                </div>
                                                <p class="mb-1 fst-italic">"<?php echo htmlspecialchars($feedback['comment']); ?>"</p>
                                            </li>
                                        <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted">No feedback has been submitted yet.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function showContent(type) {
            document.querySelectorAll('.content-section').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.box').forEach(el => el.classList.remove('active'));
            document.getElementById(type + '-content').style.display = 'block';
            document.querySelector('[onclick="showContent(\''+type+'\')"]').classList.add('active');
        }
        document.addEventListener('DOMContentLoaded', () => showContent('today'));
    </script>
</body>
</html>