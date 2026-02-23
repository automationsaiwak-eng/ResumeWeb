<?php
// admin/dashboard.php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch stats
$projects_count = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$messages_count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

// Fetch latest messages
$latest_messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Saiwak Ram Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .sidebar {
            height: 100vh;
            background: var(--nav-bg);
            border-right: 1px solid var(--glass-border);
            padding: 2rem 1rem;
        }
        .main-content {
            padding: 2rem;
        }
        .nav-link-admin {
            color: var(--text-color);
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            display: block;
            text-decoration: none;
            transition: var(--transition);
        }
        .nav-link-admin:hover, .nav-link-admin.active {
            background: var(--primary-color);
            color: white;
        }
        .stat-card {
            padding: 1.5rem;
            text-align: center;
        }
    </style>
</head>
<body data-theme="dark">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar glass">
                <h4 class="mb-4">Admin Panel</h4>
                <nav>
                    <a href="dashboard.php" class="nav-link-admin active"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="projects.php" class="nav-link-admin"><i class="fas fa-project-diagram me-2"></i> Projects</a>
                    <a href="messages.php" class="nav-link-admin"><i class="fas fa-envelope me-2"></i> Messages</a>
                    <hr>
                    <a href="logout.php" class="nav-link-admin text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Welcome, <?php echo $_SESSION['admin_name']; ?>!</h3>
                    <a href="../index.php" target="_blank" class="btn btn-outline-primary"><i class="fas fa-external-link-alt me-2"></i> View Site</a>
                </div>

                <!-- Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card glass">
                            <i class="fas fa-project-diagram fa-2x mb-2 text-primary"></i>
                            <h4><?php echo $projects_count; ?></h4>
                            <p class="mb-0 text-muted">Total Projects</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card glass">
                            <i class="fas fa-envelope fa-2x mb-2 text-success"></i>
                            <h4><?php echo $messages_count; ?></h4>
                            <p class="mb-0 text-muted">Messages</p>
                        </div>
                    </div>
                </div>

                <!-- Latest Messages -->
                <div class="glass p-4 mt-4">
                    <h5 class="mb-3">Recent Messages</h5>
                    <div class="table-responsive">
                        <table class="table table-hover text-color">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest_messages as $msg): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($msg->name); ?></td>
                                    <td><?php echo htmlspecialchars($msg->subject); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($msg->created_at)); ?></td>
                                    <td><a href="messages.php?id=<?php echo $msg->id; ?>" class="btn btn-sm btn-primary">View</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
