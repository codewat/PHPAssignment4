<?php
require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';


$customerID = $_POST['customerID'] ?? null;
$productCode = $_POST['productCode'] ?? null;
$registrationDate = date('Y-m-d H:i:s');

if ($customerID && $productCode) {
    try {
        $sql = "INSERT INTO registrations (customerID, productCode, registrationDate) 
                VALUES (:customerID, :productCode, :registrationDate)";
        $statement = $db->prepare($sql);
        $statement->bindValue(':customerID', $customerID);
        $statement->bindValue(':productCode', $productCode);
        $statement->bindValue(':registrationDate', $registrationDate);
        $statement->execute();
        
        $success = true;
    } catch (PDOException $e) {
        $success = false;
        $error = $e->getMessage();
    }
}
?>

<div class="card p-4 shadow-sm" style="max-width: 600px; margin: auto; margin-top: 100px;">
    <?php if (isset($success) && $success): ?>
        <h2 class="mb-3 text-success">Register Product</h2>
        <p>Product (<strong><?= htmlspecialchars($productCode) ?></strong>) was registered successfully.</p>
        
        <div class="mt-4">
            <a href="register_product.php" class="btn btn-primary">Register Another Product</a>
        </div>
    <?php else: ?>
        <h2 class="text-danger">Registration Error</h2>
        <p>Sorry, there was an error registering your product. Please try again.</p>
        <a href="register_product.php" class="btn btn-warning">Go Back</a>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>