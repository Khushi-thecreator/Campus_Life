<?php
// Initialize the session
session_start();

// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$email = $password = "";
$email_err = $password_err = $login_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if email is empty
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Check if password is empty
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate credentials
    if (empty($email_err) && empty($password_err)) {
        
        // --- ATTEMPT TO LOG IN AS A STUDENT FIRST ---
        $sql = "SELECT id, first_name, email, password FROM students WHERE email = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                // Check if student email exists, if so then verify password
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $first_name, $db_email, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["first_name"] = $first_name;
                            $_SESSION["role"] = "student"; // Set role
                            
                            // Redirect user to student dashboard page
                            header("location: ../dashboard.php");
                            exit; // Important to exit after redirect
                        } else {
                            // Password is not valid
                            $login_err = "Invalid email or password.";
                        }
                    }
                }
                // IF STUDENT NOT FOUND, CHECK FOR ADMIN
                else {
                    // --- ATTEMPT TO LOG IN AS AN ADMIN ---
                    $sql_admin = "SELECT id, first_name, email, password FROM admins WHERE email = ?";
                    if($stmt_admin = mysqli_prepare($link, $sql_admin)){
                        mysqli_stmt_bind_param($stmt_admin, "s", $param_email);
                        $param_email = $email;

                        if(mysqli_stmt_execute($stmt_admin)){
                             mysqli_stmt_store_result($stmt_admin);

                             if(mysqli_stmt_num_rows($stmt_admin) == 1){
                                 mysqli_stmt_bind_result($stmt_admin, $id, $first_name, $db_email, $hashed_password);
                                 if(mysqli_stmt_fetch($stmt_admin)){
                                     if(password_verify($password, $hashed_password)){
                                        // Password is correct, so start a new session
                                        session_start();
                                        
                                        // Store data in session variables
                                        $_SESSION["loggedin"] = true;
                                        $_SESSION["id"] = $id;
                                        $_SESSION["first_name"] = $first_name;
                                        $_SESSION["role"] = "admin"; // Set role
                                        
                                        // Redirect user to ADMIN dashboard page
                                        header("location: ../admin_dashboard.php");
                                        exit; // Important to exit after redirect
                                     } else {
                                         $login_err = "Invalid email or password.";
                                     }
                                 }
                             } else {
                                 $login_err = "Invalid email or password.";
                             }
                        }
                        mysqli_stmt_close($stmt_admin);
                    }
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // Close connection
    mysqli_close($link);

    // If there was a login error, show it
    if(!empty($login_err)){
        echo '<script>alert("' . $login_err . '"); window.location.href="../login.html";</script>';
    }
}
?>

