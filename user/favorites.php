<?php

require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {

    header("Location: ../login.php");
    exit;

}


$stmt = $pdo->prepare("
    SELECT
        p.*,
        f.id AS favorite_id
    FROM favorites f

    INNER JOIN properties p
        ON f.property_id = p.id

    WHERE f.user_id = ?

    ORDER BY f.created_at DESC
");

$stmt->execute([
    $_SESSION["user_id"]
]);

$favorites = $stmt->fetchAll();


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-5">

        <div>

            <h1>
                My Favorite Properties
            </h1>

            <p class="text-muted">
                Properties you have saved.
            </p>

        </div>

        <a
            href="../properties.php"
            class="btn btn-primary"
        >
            Browse Properties
        </a>

    </div>


    <?php if (!$favorites): ?>

        <div class="text-center py-5">

            <i
                class="bi bi-heart"
                style="font-size: 5rem; color: #0d6efd;"
            ></i>

            <h3 class="mt-3">
                No Favorites Yet
            </h3>

            <p class="text-muted">
                Start saving properties you like.
            </p>

            <a
                href="../properties.php"
                class="btn btn-primary"
            >
                Explore Properties
            </a>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($favorites as $property): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 border-0 shadow-sm">

                        <?php if (!empty($property["image"])): ?>

                            <img
                                src="../uploads/<?= htmlspecialchars($property["image"]) ?>"
                                class="card-img-top"
                                style="height:220px; object-fit:cover;"
                                alt="<?= htmlspecialchars($property["title"]) ?>"
                            >

                        <?php else: ?>

                            <div
                                class="d-flex align-items-center justify-content-center bg-light"
                                style="height:220px;"
                            >

                                <i
                                    class="bi bi-house-door"
                                    style="font-size:4rem;"
                                ></i>

                            </div>

                        <?php endif; ?>


                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-2">

                                <span class="badge bg-primary">

                                    <?= htmlspecialchars(
                                        $property["listing_type"]
                                    ) ?>

                                </span>

                                <span class="badge bg-secondary">

                                    <?= htmlspecialchars(
                                        $property["property_type"]
                                    ) ?>

                                </span>

                            </div>


                            <h5 class="card-title">

                                <?= htmlspecialchars(
                                    $property["title"]
                                ) ?>

                            </h5>


                            <p class="text-muted">

                                <i class="bi bi-geo-alt"></i>

                                <?= htmlspecialchars(
                                    $property["location"]
                                ) ?>

                            </p>


                            <h4 class="text-primary">

                                ₹<?= number_format(
                                    $property["price"]
                                ) ?>

                            </h4>


                            <div class="d-flex gap-2 mt-3">

                                <a
                                    href="../property-details.php?id=<?= $property["id"] ?>"
                                    class="btn btn-primary flex-grow-1"
                                >
                                    View Details
                                </a>


                                <form
                                    action="toggle-favorite.php"
                                    method="POST"
                                >

                                    <input
                                        type="hidden"
                                        name="property_id"
                                        value="<?= $property["id"] ?>"
                                    >

                                    <button
                                        class="btn btn-outline-danger"
                                        title="Remove Favorite"
                                    >

                                        <i class="bi bi-heart-fill"></i>

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>


<?php

require_once "../includes/footer.php";

?>