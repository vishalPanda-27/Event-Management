<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY from_date DESC, event_time DESC");
$stmt->execute([$_SESSION['user_id']]);
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Events</title>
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
            <h2>My Events</h2>
            
            <?php if (count($events) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><span class="badge badge-<?php echo $event['event_type']; ?>"><?php echo ucfirst($event['event_type']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($event['from_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($event['to_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($event['event_time'])); ?></td>
                                <td><?php echo htmlspecialchars($event['location']); ?></td>
                                <td><span class="badge badge-<?php echo $event['status']; ?>"><?php echo ucfirst($event['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">You haven't submitted any events yet.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
