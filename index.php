<?php
require_once 'config.php';

$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$dayOfWeek = date('w', $firstDay);
$monthName = date('F Y', $firstDay);

$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE status = 'approved' AND MONTH(event_date) = ? AND YEAR(event_date) = ?");
$stmt->execute([$month, $year]);
$events = $stmt->fetchAll();

$eventsByDate = [];
foreach ($events as $event) {
    $day = date('j', strtotime($event['event_date']));
    $eventsByDate[$day][] = $event;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Calendar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Event Management System</h1>
            <nav>
                <a href="index.php">Calendar</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="events.php">My Events</a>
                    <a href="add_event.php">Add Event</a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php">Admin Panel</a>
                        <a href="users.php">Manage Users</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="calendar-container">
            <div class="calendar-wrapper">
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn btn-secondary">← Previous</a>
                        <h2><?php echo $monthName; ?></h2>
                        <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn btn-secondary">Next →</a>
                    </div>
                    
                    <div class="calendar">
                        <div class="calendar-grid">
                            <?php
                            $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                            foreach ($days as $day) {
                                echo "<div class='calendar-day-header'>$day</div>";
                            }
                            
                            for ($i = 0; $i < $dayOfWeek; $i++) {
                                echo "<div class='calendar-day other-month'></div>";
                            }
                            
                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                echo "<div class='calendar-day'>";
                                echo "<div class='calendar-day-number'>$day</div>";
                                
                                if (isset($eventsByDate[$day])) {
                                    foreach ($eventsByDate[$day] as $event) {
                                        $eventData = htmlspecialchars(json_encode($event));
                                        echo "<div class='calendar-event {$event['event_type']}' onclick='showEventDetails($eventData)'>";
                                        echo htmlspecialchars($event['title']);
                                        echo "</div>";
                                    }
                                }
                                
                                echo "</div>";
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <strong>Legend:</strong>
                        <span class="badge badge-administrative">Administrative</span>
                        <span class="badge badge-training">Training</span>
                    </div>
                </div>
            </div>
            
            <div class="event-details-panel" id="eventDetailsPanel">
                <h3>Event Details</h3>
                <div class="no-event">Click on an event to view details</div>
            </div>
        </div>
    </div>
    
    <script>
    function showEventDetails(event) {
        const panel = document.getElementById('eventDetailsPanel');
        const eventDate = new Date(event.event_date);
        const formattedDate = eventDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        const eventTime = new Date('2000-01-01 ' + event.event_time);
        const formattedTime = eventTime.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
        
        const typeClass = event.event_type === 'administrative' ? 'badge-administrative' : 'badge-training';
        const typeName = event.event_type.charAt(0).toUpperCase() + event.event_type.slice(1);
        
        panel.innerHTML = `
            <h3>Event Details</h3>
            <div class="event-detail-item">
                <strong>Title</strong>
                <div>${event.title}</div>
            </div>
            <div class="event-detail-item">
                <strong>Type</strong>
                <div><span class="badge ${typeClass}">${typeName}</span></div>
            </div>
            <div class="event-detail-item">
                <strong>Date</strong>
                <div>${formattedDate}</div>
            </div>
            <div class="event-detail-item">
                <strong>Time</strong>
                <div>${formattedTime}</div>
            </div>
            <div class="event-detail-item">
                <strong>Location</strong>
                <div>${event.location}</div>
            </div>
            <div class="event-detail-item">
                <strong>Description</strong>
                <div>${event.description}</div>
            </div>
        `;
    }
    </script>
</body>
</html>
