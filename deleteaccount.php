<?php
@include 'database.php';

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $delete = "DELETE FROM user_form WHERE email = '$email'";

    if (mysqli_query($conn, $delete)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "✅ Account deleted successfully.";
        } else {
            echo "❌ No account found with this email.";
        }
    } else {
        echo "❌ Error deleting account.";
    }
} else {
    echo "❌ Email not provided.";
}
?>
