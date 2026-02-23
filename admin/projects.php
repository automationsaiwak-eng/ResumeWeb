<?php
// admin/projects.php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: projects.php?msg=Project deleted");
    exit();
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Saiwak Ram Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="dark">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (Repeated for simplicity or can be included) -->
            <div class="col-md-2 sidebar glass h-100 position-fixed">
                <h4 class="mb-4">Admin Panel</h4>
                <nav>
                    <a href="dashboard.php" class="nav-link-admin"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="projects.php" class="nav-link-admin active"><i class="fas fa-project-diagram me-2"></i> Projects</a>
                    <a href="messages.php" class="nav-link-admin"><i class="fas fa-envelope me-2"></i> Messages</a>
                    <hr>
                    <a href="logout.php" class="nav-link-admin text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Content Area -->
            <div class="col-md-10 offset-md-2 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Manage Projects</h3>
                    <a href="add_project.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Project</a>
                </div>

                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
                <?php endif; ?>

                <div class="glass p-4">
                    <div class="table-responsive">
                        <table class="table table-hover text-color">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Technologies</th>
                                    <th>Link</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><img src="<?php echo $project->image; ?>" width="50" height="50" class="rounded object-fit-cover" alt=""></td>
                                    <td><?php echo htmlspecialchars($project->title); ?></td>
                                    <td><?php echo htmlspecialchars($project->technologies); ?></td>
                                    <td><a href="<?php echo $project->github_link; ?>" target="_blank" class="text-info small">GitHub</a></td>
                                    <td>
                                        <a href="edit_project.php?id=<?php echo $project->id; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                                        <a href="projects.php?delete=<?php echo $project->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                    </td>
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
