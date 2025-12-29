<?php
include("database.php");

// Define upload directory
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Name = $_POST["Name"];
    $Brand = $_POST["Brand"];
    $Price = $_POST["Price"];
    $Plate = $_POST["Plate"];
    $Year = $_POST["Year"];
    $Available = $_POST["Available"];
    $Availablef = $_POST["Availablef"];
    $Distance = $_POST["Distance"];
    $Localisation = $_POST["Localisation"];   // valeurs du formulaire
    $Localisationf = $_POST["Localisationf"];
    $image_path = "";

    // Handle image upload
    if (isset($_FILES["car_image"]) && $_FILES["car_image"]["error"] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES["car_image"]["type"];

        if (in_array($file_type, $allowed_types)) {
            $extension = pathinfo($_FILES["car_image"]["name"], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $Plate) . '.' . $extension;
            $target_file = $upload_dir . $filename;

            if (move_uploaded_file($_FILES["car_image"]["tmp_name"], $target_file)) {
                $image_path = $target_file;
            } else {
                echo "<p style='color:red;'>Error uploading image.</p>";
            }
        } else {
            echo "<p style='color:red;'>Only JPG, JPEG, PNG & GIF files are allowed.</p>";
        }
    }

    // NOTE: use the actual column names in your DB: Location, Locationf, image
$sql = "INSERT INTO voiture
(Name, Brand, Price, Plate, Year, Available, Availablef, Distance, Localisation, Localisationf, image)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "<p style='color:red;'>Prepare failed: " . $conn->error . "</p>";
        exit;
    }

    // types: Name(s), Brand(s), Price(d), Plate(s), Year(i), Available(s), Availablef(s), Distance(i), Location(s), Locationf(s), image(s)
    $stmt->bind_param(
    "ssdsississs",
    $Name,
    $Brand,
    $Price,
    $Plate,
    $Year,
    $Available,
    $Availablef,
    $Distance,
    $Localisation,
    $Localisationf,
    $image_path
);

    if ($stmt->execute()) {
        echo "<p style='color:green;text-align:center;'>Vehicle added successfully</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
