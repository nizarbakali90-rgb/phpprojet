<?php
include("database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        empty($_POST["Nom"]) ||
        empty($_POST["Email"]) ||
        empty($_POST["Message"])
    ) {
        die("Tous les champs sont obligatoires");
    }

    $Nom = $_POST["Nom"];
    $Email = $_POST["Email"];
    $Message = $_POST["Message"];

    $sql = "INSERT INTO avis (Nom, Email, Message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $Nom, $Email, $Message);

    if ($stmt->execute()) {
        echo "<p style='color:green;text-align:center;'>Avis envoyé avec succès</p>";
    } else {
        echo "<p style='color:red;'>Erreur : " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
