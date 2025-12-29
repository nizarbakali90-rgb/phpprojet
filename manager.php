<?php

@include 'database.php';

session_start();

if(!isset($_SESSION['manager_name'])){
   header('location:loginform.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental - Manager Panel</title>
</a>
</head>
<body>
<header class="admin-header">
  <div class="header-container">
    <h2>🚗 BlueRent – Manager Panel</h2>

    <a href="logout.php" class="logout-btn">
      <i class="fas fa-sign-out-alt"></i> Log Out
    </a>
  </div>
</header>

    <!-- Add Vehicle Form -->
    <div class="card">
        <h2>Add New Vehicle</h2>
        <!-- Add enctype="multipart/form-data" for file uploads -->
        <form action="insert.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="Name" placeholder="Vehicle Name" required>
            <input type="text" name="Brand" placeholder="Brand" required>
            <input type="number" name="Price" placeholder="Price per Day ($)" required>
            <input type="text" name="Plate" placeholder="Plate Number" required>
            <input type="number" name="Year" placeholder="Production Year" min="1900" max="2025" required>
            
            <!-- Image Upload Field -->
            <label for="car_image" style="text-align:left; font-weight:bold;">Vehicle Image:</label>
            <input type="file" name="car_image" id="car_image" accept="image/jpeg, image/png, image/jpg, image/gif">
            <small style="text-align:left; color:#666;">Allowed formats: JPG, PNG, GIF (Max size: 2MB)</small>
            
            <input type="date" name="Available" required>
            <input type="date" name="Availablef" required>
            <input type="number" name="Distance" placeholder="Distance Traveled (km)" required>
            <input type="text" name="Localisation" placeholder="Location" required>
            <input type="text" name="Localisationf" placeholder="Final Location" required>
            <button type="submit">Add Vehicle</button>
        </form>
    </div>

    <!-- Delete Vehicle -->
    <div class="card">
        <h2>Delete Vehicle</h2>
        <form action="delete.php" method="POST">
            <input type="text" name="Plate" placeholder="Enter Plate Number to Delete" required>
            <button type="submit" class="delete">Delete Vehicle</button>
        </form>
    </div>
</div>

<!-- Show Reviews Button -->
<div class="card">
    <h2>Avis Clients</h2>
    <form action="listeravis.php" method="GET">
        <button type="submit">Afficher les avis</button>
    </form>
</div>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: #f4f6f8;
    margin: 0;
}

/* HEADER */
.admin-header {
    background: #1f2937;
    color: white;
    padding: 15px 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.header-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logout-btn {
    background: #dc2626;
    color: white;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.logout-btn:hover {
    background: #b91c1c;
}

/* CONTAINER */
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

.dashboard-title {
    text-align: center;
    margin-bottom: 40px;
    color: #1f2937;
}

/* CARDS */
.card {
    background: white;
    padding: 25px;
    margin-bottom: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}

.card h2 {
    margin-bottom: 20px;
    color: #2c7be5;
}

/* FORM */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

form input {
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

form input:focus {
    outline: none;
    border-color: #2c7be5;
}

/* FILE INPUT */
form input[type="file"] {
    border: 2px dashed #ccc;
    background: #f9f9f9;
}

/* BUTTONS */
form button {
    padding: 14px;
    background: #2c7be5;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

form button:hover {
    background: #1e5fd8;
}

.delete {
    background: #e63946;
}

.delete:hover {
    background: #c62828;
}

/* AVIS */
.avis-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.avis-item {
    background: #f9f9f9;
    border-left: 5px solid #2c7be5;
    padding: 15px;
    border-radius: 5px;
}


</style>

</body>
</html>