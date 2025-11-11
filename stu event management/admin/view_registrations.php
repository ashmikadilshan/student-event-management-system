<?php
require_once '../php/auth_check.php';
require_once '../php/db_connect.php';

requireAdmin();

$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// Get event details
$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    $_SESSION['error'] = "Event not found.";
    header('Location: dashboard.php');
    exit();
}

// Get registered participants
$stmt = $pdo->prepare("
    SELECT u.user_id, u.name, u.email, r.timestamp 
    FROM registrations r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE r.event_id = ? 
    ORDER BY r.timestamp DESC
");
$stmt->execute([$event_id]);
$participants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registrations - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">🎓 Event Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Event Registrations</h2>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                <p class="mb-1"><strong>Date:</strong> <?php echo date('F d, Y', strtotime($event['date'])); ?></p>
                <p class="mb-0"><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Registered Participants (<?php echo count($participants); ?>)</h5>
                <button onclick="window.print()" class="btn btn-sm btn-primary">Print List</button>
            </div>
            <div class="card-body">
                <?php if (count($participants) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registration Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = 1; ?>
                                <?php foreach ($participants as $participant): ?>
                                    <tr>
                                        <td><?php echo $count++; ?></td>
                                        <td><?php echo htmlspecialchars($participant['name']); ?></td>
                                        <td><?php echo htmlspecialchars($participant['email']); ?></td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($participant['timestamp'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        No participants have registered for this event yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>