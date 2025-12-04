<?php
include_once 'controllers/ServiceController.php';

$serviceController = new ServiceController();
$message = "";
$editService = null;

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_service'])) {
    if ($serviceController->createService($_POST['title'], $_POST['description'], $_POST['price'], $_POST['image_url'])) {
        $message = "Service created successfully!";
    }
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_service'])) {
    if ($serviceController->updateService($_POST['id'], $_POST['title'], $_POST['description'], $_POST['price'], $_POST['image_url'])) {
        $message = "Service updated successfully!";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    if ($serviceController->deleteService($_GET['delete'])) {
        header("Location: admin.php"); // Redirect to clear query param
        exit;
    }
}

// Handle Edit (Load data)
if (isset($_GET['edit'])) {
    $editService = $serviceController->getServiceById($_GET['edit']);
}

$services = $serviceController->getAllServices();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <header>
            <h1>Admin Dashboard</h1>
            <a href="index.php" class="nav-btn">Back to Site</a>
        </header>

        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-body">
                <h2 style="margin-bottom: 1.5rem;"><?php echo $editService ? 'Edit Service' : 'Add New Service'; ?></h2>
                <form method="POST" action="admin.php">
                    <?php if ($editService): ?>
                        <input type="hidden" name="id" value="<?php echo $editService['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label">Service Title</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo $editService ? htmlspecialchars($editService['title']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo $editService ? htmlspecialchars($editService['description']) : ''; ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $editService ? htmlspecialchars($editService['price']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Image URL</label>
                            <input type="url" name="image_url" class="form-control" required value="<?php echo $editService ? htmlspecialchars($editService['image_url']) : ''; ?>">
                        </div>
                    </div>

                    <?php if ($editService): ?>
                        <button type="submit" name="update_service" class="btn btn-primary">Update Service</button>
                        <a href="admin.php" class="btn" style="background: var(--border-color); color: white; margin-left: 0.5rem;">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="create_service" class="btn btn-primary">Create Service</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h2 style="margin-bottom: 1rem;">Manage Services</h2>
        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $services->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Service"></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                <span style="font-size: 0.85rem; color: var(--text-muted);"><?php echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; ?></span>
                            </td>
                            <td>$<?php echo htmlspecialchars($row['price']); ?></td>
                            <td>
                                <a href="admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>