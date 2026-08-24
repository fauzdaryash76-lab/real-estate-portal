<?php

require_once "config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: properties.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, u.name AS owner_name, u.email AS owner_email, u.phone AS owner_phone
    FROM properties p
    LEFT JOIN users u ON p.owner_id = u.id
    WHERE p.id = ?
");

$stmt->execute([$id]);

$property = $stmt->fetch();

if (!$property) {
    header("Location: properties.php");
    exit;
}

$is_favorite = false;

if (isset($_SESSION["user_id"])) {

    $fav = $pdo->prepare("
        SELECT id
        FROM favorites
        WHERE user_id = ? AND property_id = ?
    ");

    $fav->execute([
        $_SESSION["user_id"],
        $id
    ]);

    $is_favorite = (bool)$fav->fetch();
}

require_once "includes/header.php";
require_once "includes/navbar.php";

?>

<div class="container py-5">

    <div class="mb-4">

        <a href="properties.php" class="text-decoration-none">
            ← Back to Properties
        </a>

    </div>


    <div class="row g-5">

        <!-- Property Image -->

        <div class="col-lg-7">

            <div class="property-detail-image">

                <?php if (!empty($property["image"])): ?>

                    <img
                        src="uploads/<?= htmlspecialchars($property["image"]) ?>"
                        class="img-fluid rounded-4 w-100"
                        alt="<?= htmlspecialchars($property["title"]) ?>"
                    >

                <?php else: ?>

                    <div class="no-image-detail">

                        <i class="bi bi-house-door"></i>

                        <p>No image available</p>

                    </div>

                <?php endif; ?>

            </div>

        </div>


        <!-- Property Information -->

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between mb-3">

                        <span class="badge bg-primary">
                            <?= htmlspecialchars($property["listing_type"]) ?>
                        </span>

                        <span class="badge bg-secondary">
                            <?= htmlspecialchars($property["property_type"]) ?>
                        </span>

                    </div>


                    <h1 class="h2 mb-3">

                        <?= htmlspecialchars($property["title"]) ?>

                    </h1>


                    <p class="text-muted">

                        <i class="bi bi-geo-alt"></i>

                        <?= htmlspecialchars($property["location"]) ?>

                    </p>


                    <h2 class="text-primary fw-bold mt-4">

                        ₹<?= number_format($property["price"]) ?>

                        <?php if ($property["listing_type"] === "Rent"): ?>

                            <small class="fs-6 text-muted">
                                / month
                            </small>

                        <?php endif; ?>

                    </h2>


                    <hr>


                    <div class="row text-center mb-4">

                        <div class="col-4">

                            <i class="bi bi-door-open fs-3 text-primary"></i>

                            <div class="fw-bold">
                                <?= $property["bedrooms"] ?>
                            </div>

                            <small class="text-muted">
                                Bedrooms
                            </small>

                        </div>


                        <div class="col-4">

                            <i class="bi bi-droplet fs-3 text-primary"></i>

                            <div class="fw-bold">
                                <?= $property["bathrooms"] ?>
                            </div>

                            <small class="text-muted">
                                Bathrooms
                            </small>

                        </div>


                        <div class="col-4">

                            <i class="bi bi-rulers fs-3 text-primary"></i>

                            <div class="fw-bold">
                                <?= number_format($property["area"], 0) ?>
                            </div>

                            <small class="text-muted">
                                Sq.Ft.
                            </small>

                        </div>

                    </div>


                    <h4>
                        Description
                    </h4>

                    <p class="text-muted">

                        <?= nl2br(htmlspecialchars(
                            $property["description"] ?? "No description available."
                        )) ?>

                    </p>


                    <!-- Favorite -->

                    <?php if (isset($_SESSION["user_id"])): ?>

                        <form
                            action="user/toggle-favorite.php"
                            method="POST"
                            class="mb-3"
                        >

                            <input
                                type="hidden"
                                name="property_id"
                                value="<?= $property["id"] ?>"
                            >

                            <button
                                type="submit"
                                class="btn <?= $is_favorite ? 'btn-danger' : 'btn-outline-danger' ?> w-100"
                            >

                                <i class="bi bi-heart<?= $is_favorite ? '-fill' : '' ?>"></i>

                                <?= $is_favorite
                                    ? "Remove from Favorites"
                                    : "Add to Favorites"
                                ?>

                            </button>

                        </form>


                        <a
                            href="contact-owner.php?id=<?= $property["id"] ?>"
                            class="btn btn-primary w-100"
                        >

                            <i class="bi bi-chat-dots"></i>

                            Contact Owner

                        </a>

                    <?php else: ?>

                        <a
                            href="login.php"
                            class="btn btn-outline-danger w-100 mb-3"
                        >

                            <i class="bi bi-heart"></i>

                            Login to Add Favorite

                        </a>


                        <a
                            href="login.php"
                            class="btn btn-primary w-100"
                        >

                            Login to Contact Owner

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>


<?php

require_once "includes/footer.php";

?>