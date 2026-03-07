<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $action = $_POST['action'];
    
    if ($action == 'approve') {
        $stmt = $pdo->prepare("UPDATE events SET status = 'approved' WHERE id = ?");
        $stmt->execute([$event_id]);
    } elseif ($action == 'reject') {
        $stmt = $pdo->prepare("UPDATE events SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$event_id]);
    }
    
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->query("SELECT e.*, u.username FROM events e JOIN users u ON e.user_id = u.id ORDER BY e.created_at DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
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
                <a href="admin.php">Admin Panel</a>
                <a href="users.php">Manage Users</a>
                <a href="change_password.php">Change Password</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Admin Panel - Manage Events</h2>
            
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
                            <th>Submitted By</th>
                            <th>Status</th>
                            <th>Actions</th>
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
                                <td><?php echo htmlspecialchars($event['username']); ?></td>
                                <td><span class="badge badge-<?php echo $event['status']; ?>"><?php echo ucfirst($event['status']); ?></span></td>
                                <td>
                                    <?php if ($event['status'] == 'pending'): ?>
                                        <div class="actions">
                                            <form method="POST">
                                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-success">Approve</button>
                                            </form>
                                            <form method="POST">
                                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-danger">Reject</button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No events submitted yet.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
