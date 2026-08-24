<?php
require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's inquiries
$stmt = $pdo->prepare("
    SELECT 
        i.id,
        i.message,
        i.status,
        p.id AS property_id,
        p.title AS property_title,
        p.location,
        u.name AS owner_name
    FROM inquiries i
    INNER JOIN properties p ON i.property_id = p.id
    LEFT JOIN users u ON i.owner_id = u.id
    WHERE i.user_id = ?
    ORDER BY i.id DESC
");

$stmt->execute([$user_id]);
$inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>My Inquiries</h1>
            <p class="text-muted">
                View the inquiries you have sent to property owners.
            </p>
        </div>

        <a href="../properties.php" class="btn btn-primary">
            Browse Properties
        </a>
    </div>

    <?php if (count($inquiries) > 0): ?>

        <div class="row g-4">

            <?php foreach ($inquiries as $inquiry): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm">

                        <div class="card-body">

                            <h4 class="card-title">
                                <?= htmlspecialchars($inquiry['property_title']) ?>
                            </h4>

                            <p class="text-muted mb-2">
                                📍 <?= htmlspecialchars($inquiry['location']) ?>
                            </p>

                            <p class="mb-2">
                                <strong>Owner:</strong>
                                <?= htmlspecialchars($inquiry['owner_name'] ?? 'Property Owner') ?>
                            </p>

                            <hr>

                            <p>
                                <strong>Your Message:</strong>
                            </p>

                            <p class="text-muted">
                                <?= nl2br(htmlspecialchars($inquiry['message'])) ?>
                            </p>

                            <div class="mt-3">

                                <?php if ($inquiry['status'] === 'Pending'): ?>

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                <?php elseif ($inquiry['status'] === 'Approved'): ?>

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                <?php elseif ($inquiry['status'] === 'Rejected'): ?>

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($inquiry['status']) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <a
                                href="../property-details.php?id=<?= $inquiry['property_id'] ?>"
                                class="btn btn-outline-primary w-100 mt-3"
                            >
                                View Property
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="text-center py-5">

            <div style="font-size: 60px;">
                💬
            </div>

            <h3>No Inquiries Yet</h3>

            <p class="text-muted">
                You haven't contacted any property owners yet.
            </p>

            <a href="../properties.php" class="btn btn-primary">
                Browse Properties
            </a>

        </div>

    <?php endif; ?>

</div>

<?php
require_once "../includes/footer.php";
?>