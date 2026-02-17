<?php
require __DIR__ . '/../db/database.php';
require __DIR__ . '/../views/header.php';

// 1. Kuhaon nato ang mga incidents nga wala pay Tech (techID IS NULL)
$sql = "SELECT i.incidentID, i.title, i.dateOpened, 
               c.firstName, c.lastName, 
               p.name as productName
        FROM incidents i
        JOIN customers c ON i.customerID = c.customerID
        JOIN products p ON i.productCode = p.productCode
        WHERE i.techID IS NULL
        ORDER BY i.dateOpened ASC";

$unassigned = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// 2. Kuhaon sad nato ang listahan sa mga Technicians para sa dropdown
$tech_sql = "SELECT techID, firstName, lastName FROM technicians ORDER BY firstName";
$technicians = $db->query($tech_sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container pt-5">
    <h2 class="mb-4 text-primary">Assign Incident</h2>
    <p>Select an incident and a technician to assign for support.</p>

    <?php if (count($unassigned) > 0): ?>
        <form action="process_assignment.php" method="post" class="card shadow-sm p-4">
            
            <div class="mb-4">
                <label class="form-label fw-bold">1. Select Incident:</label>
                <select name="incidentID" class="form-select" required size="5">
                    <?php foreach ($unassigned as $row): ?>
                        <option value="<?= $row['incidentID'] ?>">
                            <?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?> - 
                            <?= htmlspecialchars($row['productName']) ?> 
                            (<?= htmlspecialchars($row['title']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">2. Select Technician:</label>
                <select name="techID" class="form-select" required>
                    <option value="">-- Select a Technician --</option>
                    <?php foreach ($technicians as $tech): ?>
                        <option value="<?= $tech['techID'] ?>">
                            <?= htmlspecialchars($tech['firstName'] . ' ' . $tech['lastName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Assign Technician</button>
                <a href="../index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-info">
            🎉 All incidents have been assigned to technicians.
        </div>
        <a href="../index.php" class="btn btn-secondary">Back to Home</a>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>