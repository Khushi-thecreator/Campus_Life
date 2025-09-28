<?php
// Include the database connection file
require_once "config.php";

// Initialize variables to store form data and errors
$first_name = $middle_name = $last_name = $email = $gr_number = $enrollment_number = $department = $password = "";
$errors = [];

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- VALIDATE AND SANITIZE INPUTS ---

    // Validate names
    if (empty(trim($_POST["first_name"]))) $errors[] = "Please enter a first name."; else $first_name = trim($_POST["first_name"]);
    $middle_name = trim($_POST["middle_name"]); // Middle name is optional
    if (empty(trim($_POST["last_name"]))) $errors[] = "Please enter a last name."; else $last_name = trim($_POST["last_name"]);

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $errors[] = "Please enter an email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    } else {
        $email = trim($_POST["email"]);
        // Check if email already exists
        $sql = "SELECT id FROM students WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $errors[] = "This email is already taken.";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Validate GR Number
    if(empty(trim($_POST["gr_number"]))) $errors[] = "Please enter a GR number."; else $gr_number = trim($_POST["gr_number"]);
    
    // Validate Enrollment Number
    if(empty(trim($_POST["enrollment_number"]))) $errors[] = "Please enter an enrollment number."; else $enrollment_number = trim($_POST["enrollment_number"]);

    // Validate Department
    if(empty(trim($_POST["department"]))) $errors[] = "Please select a department."; else $department = trim($_POST["department"]);

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $errors[] = "Please enter a password.";
    } elseif (strlen(trim($_POST["password"])) < 8) {
        $errors[] = "Password must have at least 8 characters.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
        $errors[] = "Please confirm password.";
    } else {
        if ($password != trim($_POST["confirm_password"])) {
            $errors[] = "Passwords did not match.";
        }
    }

    // --- IF NO ERRORS, INSERT INTO DATABASE ---
    if (empty($errors)) {
        // Prepare an insert statement
        $sql = "INSERT INTO students (first_name, middle_name, last_name, email, gr_number, enrollment_number, department, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssssssss", $param_first_name, $param_middle_name, $param_last_name, $param_email, $param_gr, $param_enroll, $param_dept, $param_password);

            // Set parameters
            $param_first_name = $first_name;
            $param_middle_name = $middle_name;
            $param_last_name = $last_name;
            $param_email = $email;
            $param_gr = $gr_number;
            $param_enroll = $enrollment_number;
            $param_dept = $department;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to login page
                header("location: ../login.html");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    } else {
        // Display errors if any
        echo "<h3>Error:</h3>";
        foreach ($errors as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }
    }

    // Close connection
    mysqli_close($link);
}
?>

