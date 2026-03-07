<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $event_time = $_POST['event_time'];
    $location = $_POST['location'];
    
    $stmt = $pdo->prepare("INSERT INTO events (title, description, event_type, from_date, to_date, event_time, location, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$title, $description, $event_type, $from_date, $to_date, $event_time, $location, $_SESSION['user_id']])) {
        $success = 'Event submitted successfully! Waiting for admin approval.';
    } else {
        $error = 'Failed to submit event.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Event Management System</h1>
            <nav>
                <a href="index.php">Calendar</a>
                <a href="events.php">My Events</a>
                <a href="add_event.php">Add Event</a>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php">Admin Panel</a>
                    <a href="users.php">Manage Users</a>
                <?php endif; ?>
                <a href="change_password.php">Change Password</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Add New Event</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Event Title</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Event Type</label>
                    <select name="event_type" required>
                        <option value="">Select Type</option>
                        <option value="administrative">Administrative</option>
                        <option value="training">Training</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" required>
                </div>
                
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" required>
                </div>
                
                <div class="form-group">
                    <label>Event Time</label>
                    <input type="time" name="event_time" required>
                </div>
                
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" required>
                </div>
                
                <button type="submit" class="btn">Submit Event</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
