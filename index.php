<?php
include_once 'controllers/ServiceController.php';
include_once 'controllers/OrderController.php';

$serviceController = new ServiceController();
$orderController = new OrderController();

$message = "";

// Handle Purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_service'])) {
    $service_id = $_POST['service_id'];
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];

    if ($orderController->createOrder($service_id, $customer_name, $email)) {
        $message = "Purchase simulated successfully! Thank you, " . htmlspecialchars($customer_name) . ".";
    } else {
        $message = "Error processing purchase.";
    }
}

$services = $serviceController->getAllServices();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Services</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <header>
            <h1>Elite Services</h1>
            <a href="admin.php" class="nav-btn">Admin Dashboard</a>
        </header>

        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="services-grid">
            <?php while ($row = $services->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="card-img">
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="card-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                        <div class="card-footer">
                            <span class="price">$<?php echo htmlspecialchars($row['price']); ?></span>
                            <button class="btn btn-primary" onclick="openModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['title']); ?>')">Buy Now</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Purchase Modal -->
    <div id="purchaseModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal()">&times;</button>
            <h2 style="margin-bottom: 1.5rem;">Purchase Service</h2>
            <p id="modalServiceName" style="margin-bottom: 1rem; color: var(--primary-color); font-weight: 600;"></p>

            <form method="POST" action="">
                <input type="hidden" name="service_id" id="modalServiceId">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button type="submit" name="buy_service" class="btn btn-primary" style="width: 100%;">Confirm Purchase</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id, title) {
            document.getElementById('purchaseModal').classList.add('active');
            document.getElementById('modalServiceId').value = id;
            document.getElementById('modalServiceName').textContent = 'Selected: ' + title;
        }

        function closeModal() {
            document.getElementById('purchaseModal').classList.remove('active');
        }

        // Close modal if clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('purchaseModal')) {
                closeModal();
            }
        }
    </script>
</body>

</html>