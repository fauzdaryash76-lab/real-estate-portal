<?php
require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin must be logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
   header("Location: ../login.php");
    exit;
}

// Get all inquiries
$stmt = $pdo->query("
    SELECT 
        i.*,
        u.name AS user_name,
        u.email AS user_email,
        p.title AS property_title,
        p.location AS property_location,
        o.name AS owner_name
    FROM inquiries i
    LEFT JOIN users u ON i.user_id = u.id
    LEFT JOIN properties p ON i.property_id = p.id
    LEFT JOIN users o ON i.owner_id = o.id
    ORDER BY i.id DESC
");

$inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Manage Inquiries</h1>
            <p class="text-muted">
                View and manage inquiries submitted by users.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-primary">
            ← Back to Dashboard
        </a>
    </div>

    <?php if (count($inquiries) > 0): ?>

        <div class="row g-4">

            <?php foreach ($inquiries as $inquiry): ?>

                <div class="col-12">

                    <div class="card shadow-sm">

                        <div class="card-body">

                            <div class="row">

                                <!-- User -->
                                <div class="col-md-3">
                                    <h5>User</h5>

                                    <p class="mb-1">
                                        <strong>
                                            <?= htmlspecialchars($inquiry['user_name']) ?>
                                        </strong>
                                    </p>

                                    <p class="text-muted mb-0">
                                        <?= htmlspecialchars($inquiry['user_email']) ?>
                                    </p>
                                </div>

                                <!-- Property -->
                                <div class="col-md-3">

                                    <h5>Property</h5>

                                    <p class="mb-1">
                                        <strong>
                                            <?= htmlspecialchars($inquiry['property_title']) ?>
                                        </strong>
                                    </p>

                                    <p class="text-muted mb-0">
                                        <?= htmlspecialchars($inquiry['property_location']) ?>
                                    </p>

                                </div>

                                <!-- Message -->
                                <div class="col-md-3">

                                    <h5>Message</h5>

                                    <p>
                                        <?= nl2br(htmlspecialchars($inquiry['message'])) ?>
                                    </p>

                                </div>

                                <!-- Status + Actions -->
                                <div class="col-md-3">

                                    <h5>Status</h5>

                                    <?php
                                    $status = strtolower($inquiry['status']);

                                    if ($status === 'approved') {
                                        $badge = 'success';
                                    } elseif ($status === 'rejected') {
                                        $badge = 'danger';
                                    } else {
                                        $badge = 'warning';
                                    }
                                    ?>

                                    <span class="badge bg-<?= $badge ?> mb-3">
                                        <?= htmlspecialchars($inquiry['status']) ?>
                                    </span>

                                    <div>

                                        <a
                                            href="update-inquiry.php?id=<?= $inquiry['id'] ?>&status=Approved"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Approve this inquiry?');"
                                        >
                                            Approve
                                        </a>

                                        <a
                                            href="update-inquiry.php?id=<?= $inquiry['id'] ?>&status=Rejected"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Reject this inquiry?');"
                                        >
                                            Reject
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info">
            No inquiries found.
        </div>

    <?php endif; ?>

</div>

<?php
require_once "../includes/footer.php";
?>