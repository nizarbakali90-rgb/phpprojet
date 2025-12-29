<?php
include("database.php");

$sql = "SELECT Nom, Email, Message FROM avis ORDER BY Nom DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='avis-container'>";
    while ($row = $result->fetch_assoc()) {
        echo "
        <div class='avis-item'>
            <h4>{$row['Nom']}</h4>
            <small>{$row['Email']}</small>
            <p>{$row['Message']}</p>
        </div>
        <hr>
        ";
    }
    echo "</div>";
} else {
    echo "<p>Aucun avis pour le moment.</p>";
}
?>

