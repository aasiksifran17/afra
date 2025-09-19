<?php
// Initialize the session
session_start();
 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$new_password = $confirm_password = "";
$new_password_err = $confirm_password_err = "";
$token = "";
$valid_token = false;

// Check if token is provided
if(isset($_GET["token"]) && !empty(trim($_GET["token"]))){
    $token = trim($_GET["token"]);
    
    // Validate token
    $sql = "SELECT prt.user_id, prt.expires_at, u.username 
            FROM password_reset_tokens prt 
            JOIN users u ON prt.user_id = u.id 
            WHERE prt.token = ? AND prt.expires_at > NOW()";
    
    if($stmt = $conn->prepare($sql)){
        $stmt->bind_param("s", $param_token);
        $param_token = $token;
        
        if($stmt->execute()){
            $result = $stmt->get_result();
            
            if($result->num_rows == 1){
                $row = $result->fetch_assoc();
                $user_id = $row["user_id"];
                $username = $row["username"];
                $valid_token = true;
                
                // Processing form data when form is submitted
                if($_SERVER["REQUEST_METHOD"] == "POST"){
                    // Validate new password
                    if(empty(trim($_POST["new_password"]))){
                        $new_password_err = "Please enter the new password.";     
                    } elseif(strlen(trim($_POST["new_password"])) < 6){
                        $new_password_err = "Password must have at least 6 characters.";
                    } else{
                        $new_password = trim($_POST["new_password"]);
                    }
                    
                    // Validate confirm password
                    if(empty(trim($_POST["confirm_password"]))){
                        $confirm_password_err = "Please confirm the password.";
                    } else{
                        $confirm_password = trim($_POST["confirm_password"]);
                        if(empty($new_password_err) && ($new_password != $confirm_password)){
                            $confirm_password_err = "Password did not match.";
                        }
                    }
                    
                    // Check input errors before updating the database
                    if(empty($new_password_err) && empty($confirm_password_err)){
                        // Prepare an update statement
                        $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
                        
                        if($stmt = $conn->prepare($sql)){
                            // Bind variables to the prepared statement as parameters
                            $param_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $param_id = $user_id;
                            $stmt->bind_param("si", $param_password, $param_id);
                            
                            // Attempt to execute the prepared statement
                            if($stmt->execute()){
                                // Delete the used token
                                $sql = "DELETE FROM password_reset_tokens WHERE token = ?";
                                if($delete_stmt = $conn->prepare($sql)){
                                    $delete_stmt->bind_param("s", $token);
                                    $delete_stmt->execute();
                                    $delete_stmt->close();
                                }
                                
                                // Password updated successfully. Destroy the session, and redirect to login page
                                session_destroy();
                                header("location: login.php?reset=1");
                                exit();
                            } else{
                                echo "Oops! Something went wrong. Please try again later.";
                            }

                            // Close statement
                            $stmt->close();
                        }
                    }
                }
            } else {
                // Token is invalid or expired
                $valid_token = false;
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        
        // Close statement
        $stmt->close();
    }
} else {
    // Token not provided, redirect to forgot password page
    header("location: forgot-password.php");
    exit();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Faculty of Arts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ 
            font: 14px sans-serif; 
            background: linear-gradient(135deg, #007bff, #0056b3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .wrapper{ 
            width: 400px; 
            padding: 40px; 
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .form-group { margin-bottom: 1.5rem; }
        .btn-reset { width: 100%; padding: 10px; }
        .login-link { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2 class="text-center mb-4">Reset Password</h2>
        
        <?php if($valid_token): ?>
            <p>Please fill out this form to reset your password.</p>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?token=' . $token; ?>" method="post"> 
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $new_password; ?>">
                    <span class="invalid-feedback"><?php echo $new_password_err; ?></span>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-primary btn-reset" value="Reset Password">
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-danger">Invalid or expired password reset link. Please request a new one.</div>
            <div class="text-center">
                <a href="forgot-password.php" class="btn btn-primary">Request New Reset Link</a>
            </div>
        <?php endif; ?>
        
        <div class="login-link">
            <p>Remember your password? <a href="login.php">Login here</a>.</p>
        </div>
    </div>
</body>
</html>
