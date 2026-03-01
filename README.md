# Event Management System

A fully functional PHP event management system with admin approval workflow for Administrative and Training events.

## Features

- User registration and authentication
- Two event types: Administrative and Training
- Event submission by users
- Admin approval workflow (pending/approved/rejected)
- Calendar view showing only approved events
- Works offline over LAN
- Single CSS file for all styling
- Responsive design

## Setup Instructions

### 1. Prerequisites
- XAMPP installed (Apache + MySQL + PHP)
- Web browser

### 2. Installation Steps

1. Copy the "Event Management" folder to `c:\xampp\htdocs\`

2. Start XAMPP Control Panel:
   - Start Apache
   - Start MySQL

3. Open your browser and navigate to:
   ```
   http://localhost/Event%20Management/setup.php
   ```
   This will create the database and tables automatically.

4. After successful setup, navigate to:
   ```
   http://localhost/Event%20Management/
   ```

### 3. Default Admin Credentials
- Username: `admin`
- Password: `admin123`

## Usage

### For Regular Users:
1. Register a new account or login
2. Add events via "Add Event" page
3. View your submitted events in "My Events"
4. View approved events in the calendar

### For Admin:
1. Login with admin credentials
2. Access "Admin Panel" to see all submitted events
3. Approve or reject pending events
4. Approved events will appear on the calendar

## LAN Access

To access from other computers on the same network:

1. Find your computer's IP address:
   ```
   ipconfig
   ```
   Look for IPv4 Address (e.g., 192.168.1.100)

2. On other computers, access via:
   ```
   http://192.168.1.100/Event%20Management/
   ```

## File Structure

```
Event Management/
├── config.php          # Database configuration
├── setup.php           # Database setup script
├── style.css           # Single CSS file for all pages
├── login.php           # User login
├── register.php        # User registration
├── index.php           # Calendar view
├── add_event.php       # Add new event
├── events.php          # User's events list
├── admin.php           # Admin panel
├── logout.php          # Logout functionality
└── README.md           # This file
```

## Database Schema

### users table
- id (Primary Key)
- username
- password (hashed)
- role (admin/user)
- created_at

### events table
- id (Primary Key)
- title
- description
- event_type (administrative/training)
- event_date
- event_time
- location
- user_id (Foreign Key)
- status (pending/approved/rejected)
- created_at

## Security Features

- Password hashing using PHP password_hash()
- Session-based authentication
- SQL injection prevention using prepared statements
- Role-based access control (admin/user)

## Browser Compatibility

Works on all modern browsers:
- Chrome
- Firefox
- Edge
- Safari
