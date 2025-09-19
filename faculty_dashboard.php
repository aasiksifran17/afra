<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'faculty'){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - Faculty of Arts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root { --primary-color: #28a745; --secondary-color: #218838; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; }
        .sidebar {
            min-height: 100vh; background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            color: white; padding: 20px 0; position: fixed; width: 250px; box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .main-content { margin-left: 250px; padding: 30px; }
        .header { background: white; padding: 15px 30px; border-radius: 8px; margin-bottom: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card-icon { font-size: 2rem; color: var(--primary-color); margin-bottom: 15px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center p-3">
            <h4>Faculty Portal</h4>
        </div>
        <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action bg-transparent text-white active"><i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
            <a href="#" class="list-group-item list-group-item-action bg-transparent text-white"><i class="fas fa-user-tie mr-2"></i> Profile</a>
            <a href="#" class="list-group-item list-group-item-action bg-transparent text-white"><i class="fas fa-users mr-2"></i> Students</a>
            <a href="#" class="list-group-item list-group-item-action bg-transparent text-white"><i class="fas fa-calendar-alt mr-2"></i> Events</a>
            <a href="#" class="list-group-item list-group-item-action bg-transparent text-white"><i class="fas fa-briefcase mr-2"></i> Jobs</a>
            <a href="logout.php" class="list-group-item list-group-item-action bg-transparent text-white"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
            <p class="text-muted">Faculty Dashboard Overview</p>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="card-icon"><i class="fas fa-users"></i></div>
                        <h5>Total Students</h5>
                        <h3>248</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="card-icon"><i class="fas fa-briefcase"></i></div>
                        <h5>Active Jobs</h5>
                        <h3>24</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="card-icon"><i class="fas fa-calendar"></i></div>
                        <h5>Upcoming Events</h5>
                        <h3>5</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="card-icon"><i class="fas fa-envelope"></i></div>
                        <h5>Messages</h5>
                        <h3>3</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Activities</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <div class="list-group-item border-0">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">New student registration</h6>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                        <p class="mb-1">John Doe registered as a new student</p>
                    </div>
                    <div class="list-group-item border-0">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Job posted</h6>
                            <small class="text-muted">1 day ago</small>
                        </div>
                        <p class="mb-1">Web Developer position at Tech Corp</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
