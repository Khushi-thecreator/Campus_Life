<?php
// Include the database connection file
require_once "config.php";

// Initialize variables
$first_name = $middle_name = $last_name = $email = $employee_id = $department = $password = "";
$errors = [];

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- VALIDATE AND SANITIZE INPUTS ---

    // Validate names
    if (empty(trim($_POST["first_name"]))) $errors[] = "Please enter a first name."; else $first_name = trim($_POST["first_name"]);
    $middle_name = trim($_POST["middle_name"]); // Optional
    if (empty(trim($_POST["last_name"]))) $errors[] = "Please enter a last name."; else $last_name = trim($_POST["last_name"]);

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $errors[] = "Please enter an email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    } else {
        $email = trim($_POST["email"]);
        // Check if email already exists
        $sql = "SELECT id FROM admins WHERE email = ?";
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

    // Validate Employee ID
    if(empty(trim($_POST["employee_id"]))) $errors[] = "Please enter an Employee ID."; else $employee_id = trim($_POST["employee_id"]);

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
        
        $sql = "INSERT INTO admins (first_name, middle_name, last_name, email, employee_id, department, password) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssssss", $param_first_name, $param_middle_name, $param_last_name, $param_email, $param_emp_id, $param_dept, $param_password);
            
            // Set parameters
            $param_first_name = $first_name;
            $param_middle_name = $middle_name;
            $param_last_name = $last_name;
            $param_email = $email;
            $param_emp_id = $employee_id;
            $param_dept = $department;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
            
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to login page
                header("location: ../login.html");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    } else {
        // Display errors
        echo "<h3>Error:</h3>";
        foreach ($errors as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }
    }
    
    mysqli_close($link);
}
?>

