<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Faculty of Arts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ 
            font: 14px sans-serif; 
            background: #f8f9fa;
            padding-top: 40px;
            padding-bottom: 40px;
        }
        .wrapper{ 
            width: 800px; 
            padding: 20px; 
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .welcome-text { margin-bottom: 30px; }
        .btn-logout { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="welcome-text">
            <h1 class="text-center">Welcome, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!</h1>
            <p class="text-center">You have successfully logged in as <strong><?php echo ucfirst(htmlspecialchars($_SESSION["user_type"])); ?></strong>.</p>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Your Profile</h5>
                        <p class="card-text">View and update your profile information.</p>
                        <a href="profile.php" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Messages</h5>
                        <p class="card-text">Check your messages and notifications.</p>
                        <a href="messages.php" class="btn btn-primary">View Messages</a>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if($_SESSION["user_type"] === 'alumni'): ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Job Opportunities</h5>
                        <p class="card-text">Browse available job opportunities.</p>
                        <a href="jobs.php" class="btn btn-success">View Jobs</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Alumni Network</h5>
                        <p class="card-text">Connect with other alumni.</p>
                        <a href="alumni.php" class="btn btn-success">View Network</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if($_SESSION["user_type"] === 'faculty'): ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Student Management</h5>
                        <p class="card-text">Manage student records and information.</p>
                        <a href="students.php" class="btn btn-info">Manage Students</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Post Announcements</h5>
                        <p class="card-text">Create and manage announcements.</p>
                        <a href="announcements.php" class="btn btn-info">Manage Announcements</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-danger btn-logout">Sign Out</a>
        </div>
    </div>
</body>
</html>
