<?php
// admin/messages.php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();

// Handle View Single
$selected_msg = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $selected_msg = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Saiwak Ram Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="dark">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar glass h-100 position-fixed">
                <h4 class="mb-4">Admin Panel</h4>
                <nav>
                    <a href="dashboard.php" class="nav-link-admin"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="projects.php" class="nav-link-admin"><i class="fas fa-project-diagram me-2"></i> Projects</a>
                    <a href="messages.php" class="nav-link-admin active"><i class="fas fa-envelope me-2"></i> Messages</a>
                    <hr>
                    <a href="logout.php" class="nav-link-admin text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <div class="col-md-10 offset-md-2 p-4">
                <h3>Contact Messages</h3>

                <?php if ($selected_msg): ?>
                    <div class="glass p-4 mb-4">
                        <div class="d-flex justify-content-between">
                            <h5>Subject: <?php echo htmlspecialchars($selected_msg->subject); ?></h5>
                            <a href="messages.php" class="btn btn-sm btn-outline-light">Close</a>
                        </div>
                        <hr>
                        <p><strong>From:</strong> <?php echo htmlspecialchars($selected_msg->name); ?> (<?php echo htmlspecialchars($selected_msg->email); ?>)</p>
                        <p><strong>Date:</strong> <?php echo $selected_msg->created_at; ?></p>
                        <div class="bg-dark p-3 rounded">
                            <?php echo nl2br(htmlspecialchars($selected_msg->message)); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="glass p-4">
                    <div class="table-responsive">
                        <table class="table table-hover text-color">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                <tr class="<?php echo ($selected_msg && $selected_msg->id == $msg->id) ? 'table-active' : ''; ?>">
                                    <td><?php echo htmlspecialchars($msg->name); ?></td>
                                    <td><?php echo htmlspecialchars($msg->email); ?></td>
                                    <td><?php echo htmlspecialchars($msg->subject); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($msg->created_at)); ?></td>
                                    <td><a href="messages.php?id=<?php echo $msg->id; ?>" class="btn btn-sm btn-info">View</a></td>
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
