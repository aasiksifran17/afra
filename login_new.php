<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize the session
session_start();

// Check if user is already logged in, redirect to appropriate dashboard
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    if($_SESSION["user_type"] == 'alumni') {
        header("location: alumni_dashboard.php");
    } else {
        header("location: faculty_dashboard.php");
    }
    exit;
}

// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username or email.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Check user type
    if(empty(trim($_POST["usertype"]))){
        $login_err = "Please select user type.";
    } else{
        $user_type = trim($_POST["usertype"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err) && empty($login_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, email, password_hash, user_type FROM users WHERE (username = ? OR email = ?) AND user_type = ?";
        
        if($stmt = $conn->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("sss", $param_username, $param_username, $param_usertype);
            
            // Set parameters
            $param_username = $username;
            $param_usertype = $user_type;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Store result
                $stmt->store_result();
                
                // Check if username/email exists
                if($stmt->num_rows == 1){                    
                    // Bind result variables
                    $stmt->bind_result($id, $username, $email, $hashed_password, $db_user_type);
                    if($stmt->fetch()){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            $_SESSION["user_type"] = $db_user_type;
                            
                            // Redirect user to welcome page
                            if($db_user_type == 'alumni') {
                                header("location: alumni_dashboard.php");
                            } else {
                                header("location: faculty_dashboard.php");
                            }
                            exit();
                        } else{
                            // Password is not valid
                            $login_err = "Invalid username or password.";
                        }
                    }
                } else{
                    // Username/email doesn't exist
                    $login_err = "Invalid username or password.";
                }
            } else{
                $login_err = "Oops! Something went wrong. Please try again later.";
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
  <title>Faculty of Arts | Login</title>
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
      width: 850px;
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
    }

    .input-group input, 
    .input-group select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      font-size: 14px;
    }

    .options label {
      display: flex;
      align-items: center;
      gap: 5px;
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
    }

    .btn:hover {
      background: #0056b3;
    }

    .divider {
      text-align: center;
      margin: 20px 0;
      font-size: 14px;
      color: #666;
      position: relative;
    }

    .divider::before,
    .divider::after {
      content: "";
      position: absolute;
      width: 40%;
      height: 1px;
      background: #ccc;
      top: 50%;
      transform: translateY(-50%);
    }

    .divider::before {
      left: 0;
    }

    .divider::after {
      right: 0;
    }

    .signup {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .signup a {
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    .signup a:hover {
      text-decoration: underline;
    }
    
    .back {
      display: inline-block;
      margin-top: 15px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    .back:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left side -->
    <div class="left">
      <h1>WELCOME</h1>
      
      <p>Faculty of Arts – Pass-out Student Management & Career Aid Platform.<br>
         Stay connected, explore opportunities, and build your future.</p>
      <div class="circle one"></div>
      <div class="circle two"></div>
    </div>

    <!-- Right side -->
    <div class="right">
      <h2>Sign In</h2>
      
      <?php 
      // Display login error if any
      if(!empty($login_err)){
          echo '<div class="error-message">' . $login_err . '</div>';
      }        
      ?>
      
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="input-group">
          <label for="username">Username / Email</label>
          <input type="text" id="username" name="username" placeholder="Enter your username or email" 
                 value="<?php echo htmlspecialchars($username); ?>" required>
          <?php if(!empty($username_err)): ?>
            <span class="error-message"><?php echo $username_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <?php if(!empty($password_err)): ?>
            <span class="error-message"><?php echo $password_err; ?></span>
          <?php endif; ?>
        </div>
        
        <div class="input-group">
          <label for="usertype">Login as</label>
          <select id="usertype" name="usertype" required>
            <option value="">-- Select User Type --</option>
            <option value="alumni" <?php echo (isset($_POST['usertype']) && $_POST['usertype'] == 'alumni') ? 'selected' : ''; ?>>🎓 Alumni / Pass-out Student</option>
            <option value="faculty" <?php echo (isset($_POST['usertype']) && $_POST['usertype'] == 'faculty') ? 'selected' : ''; ?>>👨‍🏫 Faculty & Career Advisor</option>
          </select>
        </div>
        
        <div class="options">
          <label><input type="checkbox" name="remember"> Remember me</label>
          <a href="forgot-password.php">Forgot Password?</a>
        </div>
        
        <button type="submit" class="btn">Sign In</button>
        
        <div class="signup">
          Don't have an account? <a href="register.php">Sign Up</a><br>
          <a class="back" href="#">← Back to Home</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
