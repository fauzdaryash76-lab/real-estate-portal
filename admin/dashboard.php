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

// Get counts
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$pendingInquiries = $pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'Pending'")->fetchColumn();

require_once "../includes/header.php";
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="text-muted">Manage your RealEstateHub website.</p>
        </div>

        <a href="../logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center">
                <h2><?php echo $totalUsers; ?></h2>
                <p class="mb-0">Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center">
                <h2><?php echo $totalProperties; ?></h2>
                <p class="mb-0">Properties</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center">
                <h2><?php echo $totalInquiries; ?></h2>
                <p class="mb-0">Total Inquiries</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center">
                <h2><?php echo $pendingInquiries; ?></h2>
                <p class="mb-0">Pending Inquiries</p>
            </div>
        </div>

    </div>

    <div class="row mt-5">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h4>Manage Inquiries</h4>
                <p>View, approve or reject user inquiries.</p>

                <a href="inquiries.php" class="btn btn-primary">
                    Manage Inquiries
                </a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h4>Manage Properties</h4>
                <p>View and manage properties listed on the website.</p>

                <a href="../properties.php" class="btn btn-primary">
                    View Properties
                </a>
            </div>
        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>