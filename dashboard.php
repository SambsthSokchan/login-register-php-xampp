<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT full_name, email, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="brand">
            <div class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"></path></svg>
            </div>
            AuthSystem<span style="color: var(--blue-600)">.Clean</span>
        </div>
        
        <a href="logout.php" class="btn-logout">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            Sign Out
        </a>
    </nav>

    <div class="dashboard-container">
        <div class="profile-card">
            <!-- Hero Section with Gradient -->
            <div class="card-hero">
                <div class="avatar-wrapper">
                    <div class="avatar">
                        <div class="avatar-inner">
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="profile-content">
                <h1 class="user-name">
                    <?php echo htmlspecialchars($user['full_name']); ?>
                    <svg class="verified-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </h1>
                <p class="user-email"><?php echo htmlspecialchars($user['email']); ?></p>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-title">User Status</div>
                        <div class="stat-value" style="color: #16a34a">Active</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Member Since</div>
                        <div class="stat-value"><?php echo date("M d, Y", strtotime($user['created_at'])); ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Role</div>
                        <div class="stat-value">Member</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>