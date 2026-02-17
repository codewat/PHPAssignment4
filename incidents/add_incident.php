<?php
require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';

$customerID = $_POST['customerID'] ?? '';
$productCode = $_POST['productCode'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$dateOpened = date('Y-m-d H:i:s'); 

if (!empty($customerID) && !empty($productCode) && !empty($title) && !empty($description)) {
    try {
        // prepare SQL INSERT statement
        $sql = "INSERT INTO incidents (customerID, productCode, dateOpened, title, description) 
                VALUES (:customerID, :productCode, :dateOpened, :title, :description)";
        
        $statement = $db->prepare($sql);
        $statement->bindValue(':customerID', $customerID);
        $statement->bindValue(':productCode', $productCode);
        $statement->bindValue(':dateOpened', $dateOpened);
        $statement->bindValue(':title', $title);
        $statement->bindValue(':description', $description);
        
        $statement->execute();
        $success = true;
    } catch (PDOException $e) {
        $success = false;
        $error_message = $e->getMessage();
    }
} else {
    $success = false;
    $error_message = "Please fill in all required fields.";
}
?>

<div class="container pt-5">
    <div class="card shadow-sm p-4" style="max-width: 700px; margin: auto;">
        <?php if (isset($success) && $success): ?>
            <h2 class="text-success mb-3">Create Incident</h2>
            <p>This incident was added to our database.</p>
            <div class="mt-4">
                <a href="create_incident.php" class="btn btn-primary">Create Another Incident</a>
                <a href="../index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        <?php else: ?>
            <h2 class="text-danger mb-3">Error Creating Incident</h2>
            <p><?= htmlspecialchars($error_message) ?></p>
            <a href="create_incident.php" class="btn btn-warning">Go Back</a>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>