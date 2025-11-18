<?php
/**
 * This script displays a paginated list of events with optional category filtering.
 *
 * The user can browse through events and filter them by category, including options for 'All', 
 * 'Corporate Events', 'Personal Events', and 'Public Events'. The script also handles pagination 
 * to display a limited number of events per page. Users who are logged in can reserve events, 
 * while non-logged-in users will be directed to the registration page.
 *
 * The script fetches events from the database using a prepared SQL query with pagination and 
 * category filters. The number of events per page is set by the `$itemsPerPage` variable, and 
 * the total number of pages is calculated based on the number of events in the database.
 */


session_start();

include 'connect.php';

// Set items per page and retrieve the current page and category from URL parameters
$itemsPerPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Calculate offset for pagination
$offset = ($page - 1) * $itemsPerPage;

// SQL query to fetch events, with optional category filtering
$sql = "SELECT * FROM events";
if ($category !== 'all') {
    $sql .= " WHERE category = :category";
}
$sql .= " LIMIT :offset, :itemsPerPage";

// Prepare and execute the SQL query
$stmt = $conn->prepare($sql);
if ($category !== 'all') {
    $stmt->bindValue(':category', $category, PDO::PARAM_STR);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':itemsPerPage', $itemsPerPage, PDO::PARAM_INT);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// SQL query to get the total number of events for pagination
$totalSql = "SELECT COUNT(*) FROM events";
if ($category !== 'all') {
    $totalSql .= " WHERE category = :category";
}
$totalStmt = $conn->prepare($totalSql);
if ($category !== 'all') {
    $totalStmt->bindValue(':category', $category, PDO::PARAM_STR);
}
$totalStmt->execute();
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $itemsPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <link rel="stylesheet" href="../new_styles.css">
    <script src="../events.js" defer></script>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <li><a href="../php/admin_profile.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="../php/profile.php">Profile</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="../php/logout.php" class="register-button">Log out</a>
            <?php else: ?>
                <a href="../php/login.php" class="register-button">Log in</a>
            <?php endif; ?>
        </nav>
        <h1>Browse Events</h1>
    </header>

    <main class="main-content">
        <h2>Upcoming Events</h2>
        <div class="filter-bar">
            <label for="category">Sort by Category:</label>
            <select id="category">
                <option value="all" <?= $category === 'all' ? 'selected' : ''; ?>>All</option>
                <option value="corporate" <?= $category === 'corporate' ? 'selected' : ''; ?>>Corporate Events</option>
                <option value="personal" <?= $category === 'personal' ? 'selected' : ''; ?>>Personal Events</option>
                <option value="public" <?= $category === 'public' ? 'selected' : ''; ?>>Public Events</option>
            </select>
        </div>

        <div class="events">
            <?php if ($events): ?>
                <?php foreach ($events as $event): ?>
                    <div class="event-card">
                        <h3><?= htmlspecialchars($event['name']); ?></h3>
                        <p><?= htmlspecialchars($event['description']); ?></p>
                        <?php if (isset($_SESSION['user'])): ?>
                            <?php if ($_SESSION['user']['role'] !== 'admin'): ?>
                                <a href="../php/reserve.php?event=<?= urlencode($event['id']); ?>" class="button">Reserve Now</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="../php/register.php?redirect=events.php" class="button">Reserve Now</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No events found in this category.</p>
            <?php endif; ?>
        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="events.php?page=<?= $page - 1; ?>&category=<?= $category; ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="events.php?page=<?= $i; ?>&category=<?= $category; ?>" <?= $i === $page ? 'class="active"' : ''; ?>>
                    <?= $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="events.php?page=<?= $page + 1; ?>&category=<?= $category; ?>">Next</a>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>Find the perfect event space!</p>
    </footer>
</body>
</html>
