<?php
require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';

$sql = "SELECT i.incidentID, i.title, i.dateOpened, 
               c.firstName, c.lastName, 
               p.name as productName
        FROM incidents i
        JOIN customers c ON i.customerID = c.customerID
        JOIN products p ON i.productCode = p.productCode
        ORDER BY i.dateOpened DESC";

$incidents = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Display Incidents</h2>
        <a href="create_incident.php" class="btn btn-primary">Create New Incident</a>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-hover table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Date Opened</th>
                    <th>Title</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($incidents) > 0): ?>
                    <?php foreach ($incidents as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                            <td><?= htmlspecialchars($row['productName']) ?></td>
                            <td><?= date('M d, Y', strtotime($row['dateOpened'])) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No incidents found in the database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <a href="../index.php" class="btn btn-secondary">Back to Main Menu</a>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>