<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in (except for login page)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page !== 'index.php' && !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1>🎓 Student Management System</h1>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <nav>
            <ul>
                <li><a href="register.php" <?php echo $current_page === 'register.php' ? 'class="active"' : ''; ?>>Register Student</a></li>
                <li><a href="search.php" <?php echo $current_page === 'search.php' ? 'class="active"' : ''; ?>>Search Student</a></li>
                <li><a href="update.php" <?php echo $current_page === 'update.php' ? 'class="active"' : ''; ?>>Update Student</a></li>
                <li><a href="delete.php" <?php echo $current_page === 'delete.php' ? 'class="active"' : ''; ?>>Delete Student</a></li>
            </ul>
        </nav>
    <?php endif; ?>
    
    <main>
        <div class="container">

