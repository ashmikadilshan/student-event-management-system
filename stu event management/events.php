<?php
session_start();
require_once 'php/db_connect.php';

// Get search query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch events
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE title LIKE ? ORDER BY date ASC");
    $stmt->execute(['%' . $search . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY date ASC");
}
$events = $stmt->fetchAll();

// Get user's registrations if logged in
$user_registrations = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT event_id FROM registrations WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_registrations = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Event Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="events.php">Events</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Dashboard</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_login.php">Admin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4 text-gradient">🎯 All Events</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Search Box -->
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <form action="" method="GET">
                    <div class="input-group shadow-lg">
                        <span class="input-group-text" style="background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); border: none; color: white;">
                            🔍
                        </span>
                        <input type="text" class="form-control" name="search" placeholder="Search events by title..." value="<?php echo htmlspecialchars($search); ?>" style="border-left: none;">
                        <button class="btn" style="background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); color: white; border: none;" type="submit">
                            🔎 Search
                        </button>
                        <?php if ($search): ?>
                            <a href="events.php" class="btn btn-outline-secondary">✕ Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Events List -->
        <div class="row">
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card event-card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    🎪 <?php echo htmlspecialchars($event['title']); ?>
                                </h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <strong>📅 Date:</strong> <?php echo date('F d, Y', strtotime($event['date'])); ?><br>
                                        <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?><br>
                                        <strong>⏰ Time:</strong> <?php echo isset($event['time']) ? date('g:i A', strtotime($event['time'])) : 'TBD'; ?>
                                    </small>
                                </p>
                                <p class="card-text mt-3"><?php echo htmlspecialchars($event['description']); ?></p>
                                
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
                                    <?php if (in_array($event['event_id'], $user_registrations)): ?>
                                        <button class="btn btn-success btn-sm mt-3 w-100">
                                            ✅ Already Registered
                                        </button>
                                    <?php else: ?>
                                        <form action="php/register_event.php" method="POST" class="d-inline w-100">
                                            <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm mt-3 w-100">
                                                🎫 Register Now
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php elseif (!isset($_SESSION['user_id'])): ?>
                                    <a href="login.php" class="btn btn-outline-primary btn-sm mt-3 w-100">
                                        🔐 Login to Register
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info shadow-lg">
                        <h5 class="alert-heading">📭 No Events Found</h5>
                        <?php if ($search): ?>
                            <p>No events found matching "<strong><?php echo htmlspecialchars($search); ?></strong>".</p>
                            <a href="events.php" class="btn btn-sm btn-outline-info">View All Events</a>
                        <?php else: ?>
                            <p>No events available at the moment. Check back soon!</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>🎓 About Us</h5>
                    <p class="small">Student Event Management System helps you discover and participate in amazing university events.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>🔗 Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none text-light">Home</a></li>
                        <li><a href="events.php" class="text-decoration-none text-light">Events</a></li>
                        <li><a href="login.php" class="text-decoration-none text-light">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>📞 Contact</h5>
                    <p class="small">
                        Email: 23it0549@itum.mrt.ac.lk<br>
                        Phone: +94 75 83 49 141
                    </p>
                </div>
            </div>
            <hr class="bg-light">
            <p class="mb-1">&copy; 2025 Student Event Management System. All rights reserved.</p>
            <p class="small mb-0">P.G.G.D Wickramapala(23it0549)</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>