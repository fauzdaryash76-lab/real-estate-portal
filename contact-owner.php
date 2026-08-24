<?php
require_once "config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$property_id = (int)($_GET['id'] ?? 0);

// Get property details
$stmt = $pdo->prepare("
    SELECT p.*, u.name AS owner_name
    FROM properties p
    LEFT JOIN users u ON p.owner_id = u.id
    WHERE p.id = ?
");
$stmt->execute([$property_id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Property not found.");
}

$message = "";
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $message = trim($_POST['message'] ?? '');

    if ($message === '') {
        $error = "Please enter a message.";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO inquiries
            (user_id, property_id, owner_id, message, status)
            VALUES (?, ?, ?, ?, 'Pending')
        ");

        $stmt->execute([
            $user_id,
            $property_id,
            $property['owner_id'],
            $message
        ]);

        $success = true;
        $message = "";
    }
}

require_once "includes/header.php";
?>

<div class="container py-5">

    <div class="mb-4">
        <a href="property-details.php?id=<?= $property_id ?>"
           class="text-decoration-none">
            ← Back to Property
        </a>
    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <h2 class="mb-3">Contact Owner</h2>

                    <h4><?= htmlspecialchars($property['title']) ?></h4>

                    <p class="text-muted mb-4">
                        <?= htmlspecialchars($property['location']) ?>
                    </p>

                    <?php if ($success): ?>

                        <div class="alert alert-success">
                            Your inquiry has been sent successfully!
                        </div>

                        <a href="property-details.php?id=<?= $property_id ?>"
                           class="btn btn-primary">
                            Back to Property
                        </a>

                    <?php else: ?>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <div class="mb-3">

                                <label class="form-label">
                                    Your Message
                                </label>

                                <textarea
                                    name="message"
                                    class="form-control"
                                    rows="6"
                                    placeholder="I am interested in this property. Please contact me with more details."
                                    required
                                ></textarea>

                            </div>

                            <button type="submit"
                                    class="btn btn-primary w-100">
                                <i class="bi bi-chat-dots"></i>
                                Send Inquiry
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require_once "includes/footer.php";
?>