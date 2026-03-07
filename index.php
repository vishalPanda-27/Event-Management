<?php
require_once 'config.php';

// Get month and year from URL parameters
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Validate month and year
if ($month < 1 || $month > 12) $month = date('n');
if ($year < 2000 || $year > 2100) $year = date('Y');

// Calculate first day of month and days in month
$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$dayOfWeek = date('w', $firstDay); // 0 = Sunday, 6 = Saturday
$monthName = date('F Y', $firstDay);

// Calculate previous month
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

// Calculate next month
$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// Get first and last day of current month as strings
$firstDayStr = date('Y-m-01', $firstDay);
$lastDayStr = date('Y-m-t', $firstDay);

// Fetch approved events that overlap with current month
$stmt = $pdo->prepare("SELECT * FROM events WHERE status = 'approved' AND from_date <= ? AND to_date >= ? ORDER BY from_date ASC");
$stmt->execute([$lastDayStr, $firstDayStr]);
$events = $stmt->fetchAll();

// Process events for display
$eventSpans = [];

foreach ($events as $event) {
    $fromDate = strtotime($event['from_date']);
    $toDate = strtotime($event['to_date']);

    // Calculate start and end days within current month
    $startDay = (int)date('j', $fromDate);
    $endDay = (int)date('j', $toDate);

    // If event starts before this month
    if ($fromDate < strtotime($firstDayStr)) {
        $startDay = 1;
    }

    // If event ends after this month
    if ($toDate > strtotime($lastDayStr)) {
        $endDay = $daysInMonth;
    }

    // Only add if event actually appears in this month
    if ($startDay <= $daysInMonth && $endDay >= 1) {
        $eventSpans[] = [
            'event' => $event,
            'start' => $startDay,
            'end' => $endDay
        ];
    }
}

// Sort events by start day to maintain consistent order
usort($eventSpans, function ($a, $b) {
    return $a['start'] - $b['start'];
});

// Prepare events data for JavaScript
$jsEvents = [];
foreach ($eventSpans as $span) {
    $jsEvents[] = $span['event'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Calendar - <?php echo $monthName; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="container">
            <h1>📅 Event Management System</h1>
            <nav>
                <a href="index.php" class="active">Calendar</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="events.php">My Events</a>
                    <a href="add_event.php">➕ Add Event</a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php">👑 Admin Panel</a>
                        <a href="users.php">👥 Manage Users</a>
                    <?php endif; ?>
                    <a href="change_password.php">🔑 Change Password</a>
                    <a href="logout.php">🚪 Logout</a>
                <?php else: ?>
                    <a href="login.php">🔑 Login</a>
                    <a href="register.php">📝 Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="calendar-container">
            <div class="calendar-wrapper">
                <div class="card">
                    <div class="month-nav">
                        <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn btn-secondary">← Previous Month</a>
                        <h2><?php echo $monthName; ?></h2>
                        <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn btn-secondary">Next Month →</a>
                    </div>

                    <div class="calendar">
                        <!-- Calendar Grid -->
                        <div class="calendar-grid">
                            <!-- Day headers -->
                            <?php
                            $shortDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                            foreach ($shortDays as $index => $day) {
                                $isWeekend = ($index == 0 || $index == 6) ? 'weekend' : '';
                                echo "<div class='calendar-day-header $isWeekend'>$day</div>";
                            }

                            // Get today's date for highlighting
                            $today = date('Y-m-d');

                            // Fill in the calendar days
                            for ($i = 0; $i < 42; $i++) { // 6 rows * 7 columns = 42 cells
                                $dayNumber = $i - $dayOfWeek + 1;

                                if ($dayNumber > 0 && $dayNumber <= $daysInMonth) {
                                    // Current month day
                                    $dateStr = date('Y-m-d', strtotime("$year-$month-$dayNumber"));
                                    $isToday = ($dateStr == $today) ? 'today' : '';
                                    $isWeekend = (date('w', strtotime($dateStr)) == 0 || date('w', strtotime($dateStr)) == 6) ? 'weekend' : '';

                                    echo "<div class='calendar-day $isToday $isWeekend' data-date='$dateStr' data-day='$dayNumber'>";
                                    echo "<div class='calendar-day-number'>$dayNumber</div>";
                                    echo "<div class='calendar-events-container' id='day-$dayNumber'></div>";
                                    echo "</div>";
                                } else {
                                    // Previous or next month day
                                    echo "<div class='calendar-day other-month'></div>";
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <div class="legend">
                        <strong>Legend:</strong>

                        <div class="legend-item">
                            <span class="badge badge-administrative">Administrative</span>
                        </div>

                        <div class="legend-item">
                            <span class="badge badge-training">Training</span>
                        </div>

                        <div class="legend-item">
                            <span class="badge" style="background: #fff3cd; color: #856404; border: 1px solid #ffc107;">Today</span>
                        </div>

                        <div class="spacer"></div>

                        <a href="?month=<?php echo date('n'); ?>&year=<?php echo date('Y'); ?>" class="btn btn-sm btn-secondary">Today</a>
                    </div>
                </div>
            </div>

            <div class="event-details-panel" id="eventDetailsPanel">
                <h3>📋 Event Details</h3>
                <div class="no-event">Click on any event to view details</div>
            </div>
        </div>
    </div>

    <script>
        // Store events data for easy access
        const eventsData = <?php echo json_encode($eventSpans); ?>;

        // Function to render events in the calendar
        function renderEvents() {
            // Clear all event containers first
            for (let day = 1; day <= <?php echo $daysInMonth; ?>; day++) {
                const container = document.getElementById(`day-${day}`);
                if (container) {
                    container.innerHTML = '';
                }
            }

            // Render each event
            eventsData.forEach((span, index) => {
                const event = span.event;
                const startDay = span.start;
                const endDay = span.end;

                // For each day in the event range
                for (let day = startDay; day <= endDay; day++) {
                    const container = document.getElementById(`day-${day}`);
                    if (container) {
                        // Determine if this is start, middle, or end of multi-day event
                        let eventClass = 'calendar-event';
                        eventClass += ` ${event.event_type}`;

                        if (startDay !== endDay) {
                            if (day === startDay) {
                                eventClass += ' multi-day-start';
                            } else if (day === endDay) {
                                eventClass += ' multi-day-end';
                            } else {
                                eventClass += ' multi-day-middle';
                            }
                        }

                        // Create event element
                        const eventEl = document.createElement('div');
                        eventEl.className = eventClass;

                        // Store event data in a data attribute
                        eventEl.setAttribute('data-event-id', event.id);
                        eventEl.setAttribute('data-event-title', event.title);
                        eventEl.setAttribute('data-event-type', event.event_type);
                        eventEl.setAttribute('data-event-from', event.from_date);
                        eventEl.setAttribute('data-event-to', event.to_date);
                        eventEl.setAttribute('data-event-time', event.event_time || '');
                        eventEl.setAttribute('data-event-location', event.location || '');
                        eventEl.setAttribute('data-event-description', event.description || '');
                        eventEl.setAttribute('data-event-created', event.created_by || '');

                        // Add click event listener
                        eventEl.onclick = function(e) {
                            e.stopPropagation();
                            const eventData = {
                                id: this.getAttribute('data-event-id'),
                                title: this.getAttribute('data-event-title'),
                                event_type: this.getAttribute('data-event-type'),
                                from_date: this.getAttribute('data-event-from'),
                                to_date: this.getAttribute('data-event-to'),
                                event_time: this.getAttribute('data-event-time'),
                                location: this.getAttribute('data-event-location'),
                                description: this.getAttribute('data-event-description'),
                                created_by: this.getAttribute('data-event-created')
                            };
                            showEventDetails(eventData);
                        };

                        // Show title only on start day or if it's a single-day event
                        if (day === startDay || startDay === endDay) {
                            eventEl.textContent = event.title;
                        } else {
                            eventEl.textContent = '⤴ ' + event.title;
                        }

                        // Add to container
                        container.appendChild(eventEl);
                    }
                }
            });
        }

        // Function to show event details
        function showEventDetails(event) {
            console.log('Showing event details:', event); // Debug log

            const panel = document.getElementById('eventDetailsPanel');

            // Parse dates
            const eventFromDate = new Date(event.from_date);
            const eventToDate = new Date(event.to_date);

            // Format dates
            const formattedFromDate = eventFromDate.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const formattedToDate = eventToDate.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Format time
            let formattedTime = 'All day';
            if (event.event_time && event.event_time !== '00:00:00' && event.event_time !== '') {
                try {
                    // Handle different time formats
                    let timeStr = event.event_time;
                    if (timeStr.includes(' ')) {
                        timeStr = timeStr.split(' ')[1];
                    }
                    const eventTime = new Date('2000-01-01 ' + timeStr);
                    if (!isNaN(eventTime.getTime())) {
                        formattedTime = eventTime.toLocaleTimeString('en-US', {
                            hour: 'numeric',
                            minute: '2-digit',
                            hour12: true
                        });
                    }
                } catch (e) {
                    console.log('Error parsing time:', e);
                    formattedTime = event.event_time;
                }
            }

            // Determine event type class and name
            const typeClass = event.event_type === 'administrative' ? 'badge-administrative' : 'badge-training';
            const typeName = event.event_type ? event.event_type.charAt(0).toUpperCase() + event.event_type.slice(1) : 'Unknown';

            // Calculate duration
            const dayDiff = Math.round((eventToDate - eventFromDate) / (1000 * 60 * 60 * 24)) + 1;
            const durationText = dayDiff === 1 ? '1 day' : dayDiff + ' days';

            panel.innerHTML = `
            <h3>📋 Event Details</h3>
            <div class="event-detail-item">
                <strong>Title</strong>
                <div>${escapeHtml(event.title || 'Untitled')}</div>
            </div>
            <div class="event-detail-item">
                <strong>Type</strong>
                <div><span class="badge ${typeClass}">${typeName}</span></div>
            </div>
            <div class="event-detail-item">
                <strong>Duration</strong>
                <div>${durationText}</div>
            </div>
            <div class="event-detail-item">
                <strong>From Date</strong>
                <div>${formattedFromDate}</div>
            </div>
            <div class="event-detail-item">
                <strong>To Date</strong>
                <div>${formattedToDate}</div>
            </div>
            <div class="event-detail-item">
                <strong>Time</strong>
                <div>${formattedTime}</div>
            </div>
            <div class="event-detail-item">
                <strong>Location</strong>
                <div>${escapeHtml(event.location || 'Not specified')}</div>
            </div>
            <div class="event-detail-item">
                <strong>Description</strong>
                <div>${escapeHtml(event.description || 'No description')}</div>
            </div>
            <div class="event-detail-item">
                <strong>Created by</strong>
                <div>${escapeHtml(event.created_by || 'Unknown')}</div>
            </div>
        `;
        }

        // Helper function to escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Render events when page loads
        document.addEventListener('DOMContentLoaded', function() {
            renderEvents();

            // Highlight today's date
            const todayObj = new Date();
            const today = todayObj.getFullYear() + '-' +
                String(todayObj.getMonth() + 1).padStart(2, '0') + '-' +
                String(todayObj.getDate()).padStart(2, '0');
            const todayCell = document.querySelector(`.calendar-day[data-date="${today}"]`);
            if (todayCell) {
                todayCell.classList.add('today');
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const panel = document.getElementById('eventDetailsPanel');
                panel.innerHTML = `
                <h3>📋 Event Details</h3>
                <div class="no-event">Click on any event to view details</div>
            `;
            }
        });
    </script>
</body>

</html>