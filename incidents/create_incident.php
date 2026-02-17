<?php
require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';

$email = trim($_POST['email'] ?? '');
$customer = null;

// check email 
if (!empty($email)) {
    $sql = "SELECT * FROM customers WHERE email = :email";
    $statement = $db->prepare($sql);
    $statement->bindValue(':email', $email);
    $statement->execute();
    $customer = $statement->fetch();
}
?>

<div class="container pt-5">
    <h2 class="mb-4">Create Incident</h2>

    <?php if (!$customer): ?>
        <p>You must login before you can create an incident.</p>
        <form action="create_incident.php" method="post" class="row g-3 shadow-sm p-4 bg-white rounded">
            <div class="col-md-6">
                <label class="form-label">Email:</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" required>
                    <button type="submit" class="btn btn-primary">Get Customer</button>
                </div>
            </div>
        </form>
        
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$customer): ?>
            <div class="alert alert-danger mt-3">Customer not found with that email address.</div>
        <?php endif; ?>

    <?php else: ?>
        <form action="add_incident.php" method="post" class="card shadow-sm p-4">
            <input type="hidden" name="customerID" value="<?= $customer['customerID'] ?>">

            <div class="mb-3">
                <label class="form-label">Customer:</label>
                <input type="text" class="form-control bg-light" 
                       value="<?= htmlspecialchars($customer['firstName'] . ' ' . $customer['lastName']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Product:</label>
                <select name="productCode" class="form-select" required>
                    <?php
                    // all products for dropdown
                    $products = $db->query("SELECT productCode, name FROM products ORDER BY name")->fetchAll();
                    foreach ($products as $product): ?>
                        <option value="<?= $product['productCode'] ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-control" required placeholder="Short summary of the issue">
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea name="description" class="form-control" rows="4" required placeholder="Detailed explanation..."></textarea>
            </div>

            <div class="d-grid gap-2 d-md-block">
                <button type="submit" class="btn btn-success px-5">Create Incident</button>
                <a href="create_incident.php" class="btn btn-secondary">Cancel/Reset</a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>