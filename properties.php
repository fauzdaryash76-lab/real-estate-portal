<?php

require_once "config/database.php";
require_once "includes/header.php";
require_once "includes/navbar.php";

/* ---------------------------------------
   SEARCH & FILTER VALUES
---------------------------------------- */

$location = trim($_GET['location'] ?? '');
$property_type = $_GET['property_type'] ?? '';
$listing_type = $_GET['listing_type'] ?? '';

$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$bedrooms = $_GET['bedrooms'] ?? '';

/* ---------------------------------------
   BUILD QUERY
---------------------------------------- */

$sql = "SELECT * FROM properties WHERE 1=1";

$params = [];

/* Location */

if ($location !== '') {

    $sql .= " AND location LIKE :location";

    $params[':location'] = "%$location%";
}

/* Property Type */

if ($property_type !== '') {

    $sql .= " AND property_type = :property_type";

    $params[':property_type'] = $property_type;
}

/* Sale / Rent */

if ($listing_type !== '') {

    $sql .= " AND listing_type = :listing_type";

    $params[':listing_type'] = $listing_type;
}

/* Minimum Price */

if ($min_price !== '') {

    $sql .= " AND price >= :min_price";

    $params[':min_price'] = $min_price;
}

/* Maximum Price */

if ($max_price !== '') {

    $sql .= " AND price <= :max_price";

    $params[':max_price'] = $max_price;
}

/* Bedrooms */

if ($bedrooms !== '') {

    $sql .= " AND bedrooms >= :bedrooms";

    $params[':bedrooms'] = $bedrooms;
}

$sql .= " ORDER BY created_at DESC";

/* ---------------------------------------
   EXECUTE QUERY
---------------------------------------- */

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$properties = $stmt->fetchAll();

?>

<!-- PAGE HEADER -->

<section class="bg-primary text-white py-5">

    <div class="container">

        <h1 class="fw-bold">
            Property Listings
        </h1>

        <p class="mb-0">
            Find your perfect property from our listings.
        </p>

    </div>

</section>


<!-- FILTER SECTION -->

<section class="py-4">

    <div class="container">

        <div class="search-box">

            <form method="GET" action="properties.php">

                <div class="row g-3">

                    <!-- Location -->

                    <div class="col-lg-3">

                        <label class="form-label">
                            Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            class="form-control"
                            placeholder="City or location"
                            value="<?= htmlspecialchars($location) ?>"
                        >

                    </div>


                    <!-- Property Type -->

                    <div class="col-lg-2">

                        <label class="form-label">
                            Property Type
                        </label>

                        <select
                            name="property_type"
                            class="form-select">

                            <option value="">
                                Any Type
                            </option>

                            <option value="House"
                                <?= $property_type === 'House' ? 'selected' : '' ?>>
                                House
                            </option>

                            <option value="Apartment"
                                <?= $property_type === 'Apartment' ? 'selected' : '' ?>>
                                Apartment
                            </option>

                            <option value="Villa"
                                <?= $property_type === 'Villa' ? 'selected' : '' ?>>
                                Villa
                            </option>

                            <option value="Commercial"
                                <?= $property_type === 'Commercial' ? 'selected' : '' ?>>
                                Commercial
                            </option>

                        </select>

                    </div>


                    <!-- Listing Type -->

                    <div class="col-lg-2">

                        <label class="form-label">
                            Listing
                        </label>

                        <select
                            name="listing_type"
                            class="form-select">

                            <option value="">
                                Buy or Rent
                            </option>

                            <option value="Sale"
                                <?= $listing_type === 'Sale' ? 'selected' : '' ?>>
                                Buy
                            </option>

                            <option value="Rent"
                                <?= $listing_type === 'Rent' ? 'selected' : '' ?>>
                                Rent
                            </option>

                        </select>

                    </div>


                    <!-- Min Price -->

                    <div class="col-lg-2">

                        <label class="form-label">
                            Min Price
                        </label>

                        <input
                            type="number"
                            name="min_price"
                            class="form-control"
                            placeholder="₹ Min"
                            value="<?= htmlspecialchars($min_price) ?>"
                        >

                    </div>


                    <!-- Max Price -->

                    <div class="col-lg-2">

                        <label class="form-label">
                            Max Price
                        </label>

                        <input
                            type="number"
                            name="max_price"
                            class="form-control"
                            placeholder="₹ Max"
                            value="<?= htmlspecialchars($max_price) ?>"
                        >

                    </div>


                    <!-- Search -->

                    <div class="col-lg-1 d-flex align-items-end">

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</section>


<!-- PROPERTY LISTINGS -->

<section class="pb-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3>
                Available Properties
            </h3>

            <span class="text-muted">
                <?= count($properties) ?> properties found
            </span>

        </div>


        <?php if (count($properties) > 0): ?>

            <div class="row g-4">

                <?php foreach ($properties as $property): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="property-card h-100">

                            <?php

                            $image = !empty($property['image'])
                                ? "uploads/" . $property['image']
                                : "assets/images/property-placeholder.jpg";

                            ?>

                            <img
                                src="<?= htmlspecialchars($image) ?>"
                                alt="<?= htmlspecialchars($property['title']) ?>"
                            >


                            <div class="p-4">

                                <div class="d-flex justify-content-between">

                                    <span class="badge bg-primary">

                                        <?= htmlspecialchars($property['listing_type']) ?>

                                    </span>

                                    <span class="badge bg-secondary">

                                        <?= htmlspecialchars($property['property_type']) ?>

                                    </span>

                                </div>


                                <h5 class="mt-3">

                                    <?= htmlspecialchars($property['title']) ?>

                                </h5>


                                <p class="text-muted">

                                    <i class="bi bi-geo-alt"></i>

                                    <?= htmlspecialchars($property['location']) ?>

                                </p>


                                <div class="property-price">

                                    ₹<?= number_format($property['price']) ?>

                                    <?php if ($property['listing_type'] === 'Rent'): ?>

                                        <small class="text-muted">
                                            / month
                                        </small>

                                    <?php endif; ?>

                                </div>


                                <div class="d-flex gap-3 text-muted mt-3">

                                    <span>
                                        <i class="bi bi-door-open"></i>
                                        <?= $property['bedrooms'] ?> Beds
                                    </span>

                                    <span>
                                        <i class="bi bi-droplet"></i>
                                        <?= $property['bathrooms'] ?> Baths
                                    </span>

                                    <span>
                                        <?= $property['area'] ?> sq.ft
                                    </span>

                                </div>


                                <a
                                    href="property-details.php?id=<?= $property['id'] ?>"
                                    class="btn btn-outline-primary w-100 mt-4">

                                    View Details

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="text-center py-5">

                <i
                    class="bi bi-house-x"
                    style="font-size: 4rem;">
                </i>

                <h3 class="mt-3">
                    No Properties Found
                </h3>

                <p class="text-muted">
                    Try changing your search filters.
                </p>

                <a
                    href="properties.php"
                    class="btn btn-primary">

                    Clear Filters

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>


<?php
require_once "includes/footer.php";
?>