<?php
// admin/edit_project.php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: projects.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: projects.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $technologies = $_POST['technologies'];
    $image = $_POST['image'];
    $github_link = $_POST['github_link'];

    if (!empty($title) && !empty($description)) {
        $update = $pdo->prepare("UPDATE projects SET title = ?, description = ?, technologies = ?, image = ?, github_link = ? WHERE id = ?");
        if ($update->execute([$title, $description, $technologies, $image, $github_link, $id])) {
            $success = "Project updated successfully!";
            // Refresh data
            $stmt->execute([$id]);
            $project = $stmt->fetch();
        } else {
            $error = "Error updating project.";
        }
    } else {
        $error = "Title and description are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project - Saiwak Ram Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-theme="dark">
    <div class="container py-5">
        <div class="glass p-4 mx-auto" style="max-width: 600px;">
            <div class="d-flex justify-content-between mb-4">
                <h4>Edit Project</h4>
                <a href="projects.php" class="btn btn-sm btn-outline-light">Back</a>
            </div>

            <?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
            <?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Project Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project->title); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($project->description); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Technologies</label>
                    <input type="text" name="technologies" class="form-control" value="<?php echo htmlspecialchars($project->technologies); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Image URL</label>
                    <input type="text" name="image" class="form-control" value="<?php echo htmlspecialchars($project->image); ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">GitHub Link</label>
                    <input type="url" name="github_link" class="form-control" value="<?php echo htmlspecialchars($project->github_link); ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">Update Project</button>
            </form>
        </div>
    </div>
</body>
</html>
