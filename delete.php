<?php
include("database.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

if (empty($_POST['Plate'])) {
    die("Plate number is required");
}

$Plate = $_POST['Plate'];

// 1️⃣ Get image path
$stmt = $conn->prepare("SELECT image FROM Voiture WHERE Plate = ?");
$stmt->bind_param("s", $Plate);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

// 2️⃣ Delete image file if exists
if ($row && !empty($row['image']) && file_exists($row['image'])) {
    unlink($row['image']);
}

// 3️⃣ Delete vehicle
$stmt = $conn->prepare("DELETE FROM Voiture WHERE Plate = ?");
$stmt->bind_param("s", $Plate);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Vehicle deleted successfully.";
} else {
    echo "No vehicle found with this plate number.";
}

$stmt->close();
$conn->close();
?>
