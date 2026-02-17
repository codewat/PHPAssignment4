<?php

require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';

//check for email
$email = '';
if (isset($_POST['email'])) {
    $email = $_POST['email'];
}
?>

<div class="container pt-5">
    <h2>Customer Login</h2>
    <p>You must login before you can register a product.</p>

    <form action="register_product.php" method="post" class="mb-5">
        <div class="row align-items-end">
            <div class="col-md-4">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </div>
    </form>

    <?php
    // check database for email
    if (!empty($email)) {
        $sql = "SELECT * FROM customers WHERE email = :email";
        $statement = $db->prepare($sql);
        $statement->bindValue(':email', $email);
        $statement->execute();
        $customer = $statement->fetch();

        if ($customer) {
            // show form if customer is found
            $product_sql = "SELECT productCode, name FROM products ORDER BY name";
            $products = $db->query($product_sql)->fetchAll();
            ?>            
            <hr>
            <h3>Register Product</h3>
            <p>Customer: <strong><?= htmlspecialchars($customer['firstName'] . ' ' . $customer['lastName']) ?></strong></p>

            <form action="register_confirm.php" method="post">
                <input type="hidden" name="customerID" value="<?= $customer['customerID'] ?>">
                
                <div class="mb-3 col-md-4">
                    <label for="productCode" class="form-label">Product:</label>
                    <select name="productCode" id="productCode" class="form-select">
                        <?php foreach ($products as $product): ?>
                            <option value="<?= $product['productCode'] ?>">
                                <?= htmlspecialchars($product['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-success">Register Product</button>
            </form>

            <?php
        } else {
            // If email is not found in database
            echo '<div class="alert alert-danger">Customer not found with that email address.</div>';
        }
    }
    ?>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>