<?php
require_once "config/database.php";
require_once "includes/header.php";
require_once "includes/navbar.php";
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7 text-white">

                <h1>Find Your Perfect Property</h1>

                <p class="lead">
                    Discover beautiful homes, apartments and commercial
                    properties at the right price.
                </p>

                <a href="properties.php" class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-search"></i>
                    Explore Properties
                </a>

            </div>

            <!-- Search Box -->
            <div class="col-lg-5 mt-4 mt-lg-0">

                <div class="search-box">

                    <h4 class="mb-4">
                        <i class="bi bi-search"></i>
                        Search Properties
                    </h4>

                    <form action="properties.php" method="GET">

                        <div class="mb-3">
                            <label class="form-label">Location</label>

                            <input
                                type="text"
                                name="location"
                                class="form-control"
                                placeholder="Enter city or location">
                        </div>

                        <div class="mb-3">

                            <label class="form-label">Property Type</label>

                            <select name="property_type" class="form-select">

                                <option value="">Any Type</option>
                                <option value="House">House</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Villa">Villa</option>
                                <option value="Commercial">Commercial</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Looking For</label>

                            <select name="listing_type" class="form-select">

                                <option value="">Buy or Rent</option>
                                <option value="Sale">Buy</option>
                                <option value="Rent">Rent</option>

                            </select>

                        </div>

                        <button type="submit" class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Search Properties

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- Features Section -->
<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2>Why Choose RealEstateHub?</h2>

            <p class="text-muted">
                Everything you need to find your next property.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-box">

                    <i class="bi bi-house-door"></i>

                    <h4 class="mt-3">
                        Wide Selection
                    </h4>

                    <p class="text-muted">
                        Browse properties across different locations,
                        prices and property types.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-box">

                    <i class="bi bi-funnel"></i>

                    <h4 class="mt-3">
                        Easy Filters
                    </h4>

                    <p class="text-muted">
                        Quickly find properties using our powerful
                        search and filtering system.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-box">

                    <i class="bi bi-person-check"></i>

                    <h4 class="mt-3">
                        Contact Owners
                    </h4>

                    <p class="text-muted">
                        Contact property owners directly and
                        send inquiries about properties.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Call To Action -->
<section class="bg-primary text-white py-5">

    <div class="container text-center">

        <h2>Ready to Find Your New Home?</h2>

        <p class="lead">
            Start exploring properties today.
        </p>

        <a href="properties.php"
           class="btn btn-light btn-lg">

            View Properties

        </a>

    </div>

</section>


<?php
require_once "includes/footer.php";
?>