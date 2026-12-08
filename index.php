<?php
require 'db.php';

if (isset($_POST['register_event']) && isset($_SESSION['user_id'])) {
    $event_id = (int)$_POST['event_id'];
    $user_id  = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT IGNORE INTO registrations (user_id, event_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();
    $msg = "Successfully registered for event!";
}

$search   = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sql      = "SELECT * FROM events WHERE title LIKE ?";
$params   = ["%$search%"];
$types    = "s";

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$events = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head><title>Community Resource & Event Platform</title></head>
<body>
    <h1>Local Community Events, Workshops & Volunteer Opportunities</h1>
    <p>
        <?php if (isset($_SESSION['user_id'])): ?>
            Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?> | <a href="admin.php">Admin Dashboard</a><?php endif; ?>
        <?php else: ?>
            <a href="login.php">Log In</a> | <a href="register_user.php">Create Account</a>
        <?php endif; ?>
    </p>
    <?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

    <form method="GET">
        <input type="text" name="search" placeholder="Search events..." value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="">All Categories</option>
            <option value="Event" <?= $category==='Event'?'selected':'' ?>>Event</option>
            <option value="Workshop" <?= $category==='Workshop'?'selected':'' ?>>Workshop</option>
            <option value="Volunteer" <?= $category==='Volunteer'?'selected':'' ?>>Volunteer</option>
        </select>
        <button type="submit">Filter</button>
    </form>
    <hr>

    <?php while ($row = $events->fetch_assoc()): ?>
        <div>
            <h3><?= htmlspecialchars($row['title']) ?> (<?= htmlspecialchars($row['category']) ?>)</h3>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <p><strong>Date:</strong> <?= $row['event_date'] ?> | <strong>Location:</strong> <?= htmlspecialchars($row['location']) ?> | <strong>Capacity:</strong> <?= $row['capacity'] ?></p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST">
                    <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
                    <button type="submit" name="register_event">Register</button>
                </form>
            <?php else: ?>
                <p><a href="login.php">Log in</a> to register.</p>
            <?php endif; ?>
        </div><hr>
    <?php endwhile; ?>
</body>
</html>
