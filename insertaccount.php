<?php
@include 'database.php';

if (
    isset($_GET['Name']) &&
    isset($_GET['email']) &&
    isset($_GET['password']) &&
    isset($_GET['user_type'])
) {
    $name = mysqli_real_escape_string($conn, $_GET['Name']);
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    $password = md5($_GET['password']); // même méthode que login
    $user_type = mysqli_real_escape_string($conn, $_GET['user_type']);

    // Vérifier si l'email existe déjà
    $check = "SELECT * FROM user_form WHERE email = '$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "❌ Email already exists.";
    } else {
        $insert = "INSERT INTO user_form(name, email, password, user_type)
                   VALUES('$name', '$email', '$password', '$user_type')";

        if (mysqli_query($conn, $insert)) {
            echo "✅ Account added successfully.";
        } else {
            echo "❌ Error adding account.";
        }
    }
} else {
    echo "❌ Missing data.";
}
?>
