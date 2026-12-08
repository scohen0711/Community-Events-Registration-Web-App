<?php
require 'db.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Access denied. Admins only.");
}

if (isset($_POST['add_event'])) {
    $stmt = $conn->prepare("INSERT INTO events (title, category, description, event_date, location, capacity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $_POST['title'], $_POST['category'], $_POST['description'], $_POST['event_date'], $_POST['location'], $_POST['capacity']);
    $stmt->execute();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM events WHERE event_id = $id");
}

$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
    <h2>Admin Dashboard - Manage Events (<a href="index.php">View Public Site</a>)</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Event Title" required>
        <select name="category">
            <option value="Event">Event</option>
            <option value="Workshop">Workshop</option>
            <option value="Volunteer">Volunteer</option>
        </select>
        <input type="datetime-local" name="event_date" required>
        <input type="text" name="location" placeholder="Location" required>
        <input type="number" name="capacity" placeholder="Capacity" required><br><br>
        <textarea name="description" placeholder="Event Description" rows="3" cols="50" required></textarea><br><br>
        <button type="submit" name="add_event">Create Event</button>
    </form>
    <hr>

    <?php while ($ev = $events->fetch_assoc()): ?>
        <h4><?= htmlspecialchars($ev['title']) ?> (<?= $ev['event_date'] ?>) <a href="?delete=<?= $ev['event_id'] ?>">[Delete]</a></h4>
        <strong>Attendees:</strong>
        <ul>
            <?php
            $attendees = $conn->query("SELECT u.full_name, u.email FROM registrations r JOIN users u ON r.user_id = u.user_id WHERE r.event_id = " . $ev['event_id']);
            while ($att = $attendees->fetch_assoc()) {
                echo "<li>" . htmlspecialchars($att['full_name']) . " (" . htmlspecialchars($att['email']) . ")</li>";
            }
            ?>
        </ul>
    <?php endwhile; ?>
</body>
</html>
