<?php

require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {

    header("Location: ../login.php");
    exit;

}

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<div class="container py-5">

    <div class="mb-5">

        <h1>
            Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!
        </h1>

        <p class="text-muted">
            Manage your RealEstateHub account.
        </p>

    </div>


    <div class="row g-4">

        <div class="col-md-4">

            <div class="feature-box">

                <i class="bi bi-heart"></i>

                <h4 class="mt-3">
                    Favorite Properties
                </h4>

                <p class="text-muted">
                    View properties you have saved.
                </p>

                <a
                    href="favorites.php"
                    class="btn btn-primary">

                    View Favorites

                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="feature-box">

                <i class="bi bi-chat-dots"></i>

                <h4 class="mt-3">
                    My Inquiries
                </h4>

                <p class="text-muted">
                    View your property inquiries.
                </p>

                <a
                    href="inquiries.php"
                    class="btn btn-primary">

                    View Inquiries

                </a>

            </div>

        </div>


        <div class="col-md-4">

            <div class="feature-box">

                <i class="bi bi-search"></i>

                <h4 class="mt-3">
                    Browse Properties
                </h4>

                <p class="text-muted">
                    Find your next home or investment.
                </p>

                <a
                    href="../properties.php"
                    class="btn btn-primary">

                    Browse Now

                </a>

            </div>

        </div>

    </div>

</div>


<?php
require_once "../includes/footer.php";
?>