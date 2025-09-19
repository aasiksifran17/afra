<?php
// Initialize the session
session_start();
 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$email = "";
$email_err = "";
$message = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter your email address.";
    } else{
        $email = trim($_POST["email"]);
        
        // Check if email exists
        $sql = "SELECT id, username FROM users WHERE email = ?";
        
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("s", $param_email);
            
            // Set parameters
            $param_email = $email;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Store result
                $stmt->store_result();
                
                // Check if email exists
                if($stmt->num_rows == 1){                    
                    // Bind result variables
                    $stmt->bind_result($id, $username);
                    if($stmt->fetch()){
                        // Generate a unique token
                        $token = bin2hex(random_bytes(32));
                        $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));
                        
                        // Store token in database
                        $sql = "INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
                        
                        if($stmt = $conn->prepare($sql)){
                            $stmt->bind_param("iss", $id, $token, $expires);
                            
                            if($stmt->execute()){
                                // Send email with reset link (in a real application)
                                $reset_link = "http://".$_SERVER['HTTP_HOST']."/reset-password.php?token=".$token;
                                
                                // For demo purposes, we'll just show the reset link
                                $message = "<div class='alert alert-info'>Password reset link: <a href='$reset_link'>$reset_link</a></div>";
                                
                                // In a real application, you would send an email here
                                // mail($email, "Password Reset", "Click the following link to reset your password: $reset_link");
                            }
                        }
                    }
                } else {
                    // Email doesn't exist, but we don't want to reveal that
                    $message = "<div class='alert alert-info'>If your email exists in our system, you will receive a password reset link.</div>";
                }
            } else{
                $message = "<div class='alert alert-danger'>Oops! Something went wrong. Please try again later.</div>";
            }
            
            // Close statement
            $stmt->close();
        }
    }
    
    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Faculty of Arts</title>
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
        <p>Please enter your email address and we'll send you a link to reset your password.</p>
        
        <?php echo $message; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                <span class="invalid-feedback"><?php echo $email_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary btn-reset" value="Send Reset Link">
            </div>
            <div class="login-link">
                <p>Remember your password? <a href="login.php">Login here</a>.</p>
            </div>
        </form>
    </div>
</body>
</html>
