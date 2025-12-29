<style>
body {
    background: #f4f6f8;
    font-family: Arial, sans-serif;
}

.car-container {
    max-width: 1100px;
    margin: 30px auto;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.car-card {
    display: flex;
    background: white;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,.1);
    overflow: hidden;
}

.car-image {
    width: 300px;
    flex-shrink: 0;
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.car-details {
    padding: 20px;
    flex: 1;
}

.car-details h2 {
    margin: 0 0 10px;
    color: #2c7be5;
}

.car-info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px 20px;
    font-size: 14px;
}

.car-info span {
    color: #555;
}

.price {
    font-size: 20px;
    font-weight: bold;
    color: #2c7be5;
    margin: 15px 0;
}

.actions {
    margin-top: 15px;
}

.actions a {
    text-decoration: none;
    background: #2c7be5;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: bold;
    transition: 0.2s;
}

.actions a:hover {
    background: #1a5dcc;
}

@media (max-width: 768px) {
    .car-card {
        flex-direction: column;
    }
    .car-image {
        width: 100%;
        height: 220px;
    }
}
</style>

<?php
include("database.php");

$sql = "SELECT * FROM Voiture";
$result = mysqli_query($conn, $sql);

echo "<div class='car-container'>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        $img = (!empty($row['image']) && file_exists($row['image']))
               ? $row['image']
               : 'uploads/no-image.png';

        echo "
        <div class='car-card'>
            <div class='car-image'>
                <img src='{$img}' alt='Car image'>
            </div>

            <div class='car-details'>
                <h2>{$row['Name']} ({$row['Brand']})</h2>

                <div class='car-info'>
                    <span><b>Plate:</b> {$row['Plate']}</span>
                    <span><b>Year:</b> {$row['Year']}</span>
                    <span><b>Available:</b> {$row['Available']}</span>
                    <span><b>Return:</b> {$row['Availablef']}</span>
                    <span><b>Distance:</b> {$row['Distance']} km</span>
                    <span><b>From:</b> {$row['Localisation']}</span>
                    <span><b>To:</b> {$row['Localisationf']}</span>
                </div>

                <div class='price'>
                    {$row['Price']} MAD / day
                </div>

                <div class='actions'>
                    <a href='commander.php?id={$row['Id']}'>Commander</a>
                </div>
            </div>
        </div>
        ";
    }
}

echo "</div>";
?>
