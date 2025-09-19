<?php
// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$username = $email = $password = $confirm_password = "";
$username_err = $email_err = $password_err = $confirm_password_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Validate username
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter a username.";
    } else{
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE username = ?";
        
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("s", $param_username);
            
            // Set parameters
            $param_username = trim($_POST["username"]);
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // store result
                $stmt->store_result();
                
                if($stmt->num_rows == 1){
                    $username_err = "This username is already taken.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            $stmt->close();
        }
    }
    
    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } else{
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
        
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("s", $param_email);
            
            // Set parameters
            $param_email = trim($_POST["email"]);
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // store result
                $stmt->store_result();
                
                if($stmt->num_rows == 1){
                    $email_err = "This email is already registered.";
                } else{
                    $email = trim($_POST["email"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            $stmt->close();
        }
    }
    
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm password.";     
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
    
    // Get user type
    $user_type = isset($_POST["user_type"]) ? $_POST["user_type"] : '';
    
    // Check input errors before inserting in database
    if(empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err) && !empty($user_type)){
        
        // Prepare an insert statement
        $sql = "INSERT INTO users (username, email, password_hash, user_type) VALUES (?, ?, ?, ?)";
         
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("ssss", $param_username, $param_email, $param_password, $param_user_type);
            
            // Set parameters
            $param_username = $username;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
            $param_user_type = $user_type;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Redirect to login page
                header("location: login.php?registered=1");
                exit();
            } else{
                echo "Something went wrong. Please try again later.";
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
  <title>Sign Up - Faculty of Arts</title>
  <style>
    /* General reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(135deg, #007bff, #0056b3);
    }

    .container {
      display: flex;
      width: 900px;
      max-width: 95%;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    /* Left Section */
    .left {
      flex: 1;
      background: linear-gradient(135deg, #007bff, #004aad);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
      position: relative;
    }

    .left h1 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .left p {
      font-size: 15px;
      line-height: 1.6;
      opacity: 0.9;
    }

    .circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
    }

    .circle.one {
      width: 150px;
      height: 150px;
      bottom: -40px;
      left: -40px;
    }

    .circle.two {
      width: 100px;
      height: 100px;
      top: 20px;
      right: 20px;
    }

    /* Right Section */
    .right {
      flex: 1;
      padding: 50px;
      overflow-y: auto;
      max-height: 90vh;
    }

    .right h2 {
      margin-bottom: 20px;
      font-size: 24px;
      font-weight: bold;
      color: #222;
    }

    .error-message {
      color: #dc3545;
      font-size: 14px;
      margin-bottom: 15px;
      text-align: center;
      padding: 10px;
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
      border-radius: 4px;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 5px;
      color: #333;
      font-weight: 500;
    }

    .input-group input, 
    .input-group select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
      transition: border-color 0.3s;
    }

    .input-group input:focus, 
    .input-group select:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .input-group .invalid-feedback {
      color: #dc3545;
      font-size: 13px;
      margin-top: 5px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: white;
      font-size: 16px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
      margin-top: 10px;
    }

    .btn:hover {
      background: #0056b3;
    }

    .btn-secondary {
      background: #6c757d;
    }

    .btn-secondary:hover {
      background: #5a6268;
    }

    .signup {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #666;
    }

    .signup a {
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    .signup a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        max-height: 100vh;
      }
      
      .left {
        padding: 30px 20px;
      }
      
      .right {
        padding: 30px;
        max-height: none;
      }
      
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left side -->
    <div class="left">
      <h1>WELCOME</h1>
      <p>Join our community of alumni and faculty members.<br>
         Create your account to access exclusive resources and opportunities.</p>
      <div class="circle one"></div>
      <div class="circle two"></div>
    </div>

    <!-- Right side -->
    <div class="right">
      <h2>Create Account</h2>
      
      <?php 
      // Display any registration errors
      if(!empty($username_err) || !empty($email_err) || !empty($password_err) || !empty($confirm_password_err)){
          $error_message = '';
          $error_message .= !empty($username_err) ? $username_err . ' ' : '';
          $error_message .= !empty($email_err) ? $email_err . ' ' : '';
          $error_message .= !empty($password_err) ? $password_err . ' ' : '';
          $error_message .= !empty($confirm_password_err) ? $confirm_password_err : '';
          echo '<div class="error-message">' . trim($error_message) . '</div>';
      }        
      ?>
      
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="input-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" 
                 class="<?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>"
                 value="<?php echo htmlspecialchars($username); ?>" 
                 placeholder="Choose a username" required>
          <?php if(!empty($username_err)): ?>
            <span class="invalid-feedback"><?php echo $username_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" 
                 class="<?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>"
                 value="<?php echo htmlspecialchars($email); ?>" 
                 placeholder="Enter your email address" required>
          <?php if(!empty($email_err)): ?>
            <span class="invalid-feedback"><?php echo $email_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" 
                 class="<?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>"
                 placeholder="Create a password (min 6 characters)" required>
          <?php if(!empty($password_err)): ?>
            <span class="invalid-feedback"><?php echo $password_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" 
                 class="<?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>"
                 placeholder="Confirm your password" required>
          <?php if(!empty($confirm_password_err)): ?>
            <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="user_type">I am a</label>
          <select id="user_type" name="user_type" class="<?php echo (isset($user_type_err)) ? 'is-invalid' : ''; ?>" required>
            <option value="">-- Select User Type --</option>
            <option value="alumni" <?php echo (isset($user_type) && $user_type == 'alumni') ? 'selected' : ''; ?>>🎓 Alumni / Pass-out Student</option>
            <option value="faculty" <?php echo (isset($user_type) && $user_type == 'faculty') ? 'selected' : ''; ?>>👨‍🏫 Faculty & Career Advisor</option>
          </select>
        </div>
        
        <button type="submit" class="btn">Create Account</button>
        <button type="reset" class="btn btn-secondary">Clear Form</button>
        
        <div class="signup">
          Already have an account? <a href="login.php">Sign in here</a>
        </div>
        
      </form>
    </div>
  </div>
</body>
</html>
