<?php

require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = (int)$_SESSION["user_id"];
$property_id = (int)($_POST["property_id"] ?? 0);

if ($property_id <= 0) {
    header("Location: ../properties.php");
    exit;
}


// Check whether already favorite

$stmt = $pdo->prepare("
    SELECT id
    FROM favorites
    WHERE user_id = ? AND property_id = ?
");

$stmt->execute([
    $user_id,
    $property_id
]);

$favorite = $stmt->fetch();


if ($favorite) {

    // Remove favorite

    $delete = $pdo->prepare("
        DELETE FROM favorites
        WHERE user_id = ? AND property_id = ?
    ");

    $delete->execute([
        $user_id,
        $property_id
    ]);

} else {

    // Add favorite

    $insert = $pdo->prepare("
        INSERT INTO favorites
        (user_id, property_id)
        VALUES (?, ?)
    ");

    $insert->execute([
        $user_id,
        $property_id
    ]);
}


header(
    "Location: ../property-details.php?id=" . $property_id
);

exit;

?>