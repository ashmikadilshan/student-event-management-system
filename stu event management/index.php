<?php
session_start();
require_once 'php/db_connect.php';

// Get upcoming events
$stmt = $pdo->query("SELECT * FROM events WHERE date >= CURDATE() ORDER BY date ASC LIMIT 3");
$upcoming_events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Event Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Event Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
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

    <!-- Hero Section (cover photo) -->
    <div class="hero-section has-cover">
        <div class="container text-white">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <h1 class="display-4 fw-bold mb-3">Welcome to Student Event Management</h1>
                    <p class="lead mb-4">Discover, Register, and Participate in University Events</p>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn btn-light btn-lg me-2">Get Started</a>
                        <a href="events.php" class="btn btn-outline-light btn-lg">Browse Events</a>
                    <?php else: ?>
                        <a href="events.php" class="btn btn-light btn-lg">View All Events</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!--
            Cover image: save the provided cover photo as:
            images/itum.jpg
            If you prefer a different filename, update the CSS rule for .hero-section.has-cover.
        -->
    </div>

        <!-- Features Section -->
        <div class="container my-5">
            <h2 class="text-center mb-5 text-gradient">✨ Why Choose Us? ✨</h2>
            <div class="row text-center mb-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">📅</div>
                        <h4>Easy Event Discovery</h4>
                        <p>Browse and search through all university events in one place</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">✅</div>
                        <h4>Quick Registration</h4>
                        <p>Register for events with just a single click</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">🔔</div>
                        <h4>Stay Updated</h4>
                        <p>Get information about upcoming events and activities</p>
                    </div>
                </div>
            </div>        <!-- Upcoming Events -->
        <h2 class="text-center mb-5 text-gradient">🎯 Upcoming Events</h2>
        <div class="row">
            <?php if (count($upcoming_events) > 0): ?>
                <?php foreach ($upcoming_events as $event): ?>
                    <div class="col-md-4 mb-4">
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
                                <p class="card-text mt-3"><?php echo substr(htmlspecialchars($event['description']), 0, 100); ?>...</p>
                                <a href="events.php" class="btn btn-primary btn-sm mt-3">
                                    👁️ View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info" role="alert">
                        <h4 class="alert-heading">📭 No Events Yet</h4>
                        <p>No upcoming events at the moment. Please check back soon!</p>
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