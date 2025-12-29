<?php
@include 'database.php';
session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:loginform.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental - Admin Panel</title>

    <style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(120deg, #1e3c72, #2a5298);
    margin: 0;
}

/* HEADER */
.admin-header {
    background: rgba(0,0,0,0.35);
    backdrop-filter: blur(6px);
    padding: 16px 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

.header-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
}

.logout-btn {
    background: #e74c3c;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.logout-btn:hover {
    background: #c0392b;
}

/* CONTAINER */
.container {
    max-width: 900px;
    margin: 40px auto;
}

/* TITLE */
.dashboard-title {
    text-align: center;
    color: white;
    margin-bottom: 35px;
}

/* CARD */
.card {
    background: white;
    border-radius: 14px;
    padding: 28px;
    margin-bottom: 30px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.card h2 {
    margin-bottom: 20px;
    color: #2a5298;
}

/* FORM */
form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

input[type="text"],
input[type="email"] {
    padding: 13px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

input:focus {
    outline: none;
    border-color: #2a5298;
}

/* RADIO */
.radio-group {
    display: flex;
    gap: 25px;
    margin-top: 8px;
}

.radio-group label {
    font-weight: bold;
    cursor: pointer;
}

/* BUTTONS */
button {
    padding: 13px;
    border-radius: 8px;
    border: none;
    font-size: 16px;
    cursor: pointer;
    background: #2a5298;
    color: white;
    transition: 0.3s;
}

button:hover {
    background: #1e3c72;
}

.delete {
    background: #e74c3c;
}

.delete:hover {
    background: #c0392b;
}

@media (max-width: 600px) {
    .radio-group {
        flex-direction: column;
    }
}

    </style>
</head>
<body>
<header class="admin-header">
  <div class="header-container">
    <h2>🔐 BlueRent – Admin Panel</h2>

    <a href="logout.php" class="logout-btn">
      <i class="fas fa-sign-out-alt"></i> Log Out
    </a>
  </div>
</header>

    <!-- Delete Account -->
    <div class="card">
        <h2>Delete Account</h2>
        <form action="deleteaccount.php" method="POST">
            <input type="email" name="email" placeholder="Enter Email to Delete" required>
            <button type="submit" class="delete">Delete Account</button>
        </form>
    </div>

    <!-- Add Account -->
    <div class="card">
        <h2>Add Account</h2>
        <form action="insertaccount.php" method="GET">
            <input type="text" name="Name" placeholder="Enter Name" required>
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="text" name="password" placeholder="Enter Password" required>

            <strong>User Type</strong>
            <div class="radio-group">
                <label>
                    <input type="radio" name="user_type" value="admin" required>
                    Admin
                </label>

                <label>
                    <input type="radio" name="user_type" value="manager">
                    Manager
                </label>

                <label>
                    <input type="radio" name="user_type" value="user">
                    User
                </label>
            </div>

            <button type="submit">Add Account</button>
        </form>
    </div>

    <!-- Display Accounts -->
    <div class="card">
        <h2>Accounts</h2>
        <form action="listeraccount.php" method="GET">
            <button type="submit">Display Accounts</button>
        </form>
    </div>

</div>

</body>
</html>
