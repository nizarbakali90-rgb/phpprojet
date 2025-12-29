<?php
@include 'database.php';
session_start();

$error = [];

if (isset($_POST['submit'])) {

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass  = md5($_POST['password']); // keep md5 if your DB uses it

   $select = "SELECT * FROM user_form WHERE email = '$email' AND password = '$pass'";
   $result = mysqli_query($conn, $select);

   if (mysqli_num_rows($result) > 0) {

      $row = mysqli_fetch_assoc($result);

      // Check role and set proper session
      if ($row['user_type'] === 'admin') {
          $_SESSION['admin_name'] = $row['email']; // store email or name
          header('location: admin.php');
          exit;
      }

      if ($row['user_type'] === 'manager') {
          $_SESSION['manager_name'] = $row['email'];
          header('location: manager.php');
          exit;
      }

      if ($row['user_type'] === 'user') {
          $_SESSION['user_name'] = $row['email'];
          header('location: navigateur2.php');
          exit;
      }

   } else {
      $error[] = 'Incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login Form</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Login Now</h3>
      <?php
      if(!empty($error)){
         foreach($error as $err){
            echo '<span class="error-msg">'.$err.'</span>';
         };
      };
      ?>
      <input type="email" name="email" required placeholder="Enter your email">
      <input type="password" name="password" required placeholder="Enter your password">
      <input type="submit" name="submit" value="Login Now" class="form-btn">
      <p>Don't have an account? <a href="registerform.php">Register Now</a></p>
   </form>

</div>

</body>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    min-height: 100vh;
    background: url(https://northafricapost.com/wp-content/uploads/2025/01/afcon_2025_morocco.webp);
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
}

.form-container {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

.form-container form {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-container form h3 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
    color: #fff;
    letter-spacing: 1px;
}

.form-container form input {
    width: 100%;
    padding: 14px;
    margin: 6px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    font-size: 15px;
}

.form-container form input::placeholder {
    color: #999;
}

.form-btn {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    color: #fff;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s ease;
    padding: 14px;
    border-radius: 8px;
    border: none;
}

.form-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 114, 255, 0.4);
}

.form-container form p {
    margin-top: 20px;
    text-align: center;
    color: #eee;
    font-size: 14px;
}

.form-container form p a {
    color: #00c6ff;
    text-decoration: none;
    font-weight: 500;
}

.form-container form p a:hover {
    text-decoration: underline;
}

.error-msg {
    display: block;
    background: rgba(255, 0, 0, 0.15);
    color: #ffb3b3;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
    text-align: center;
    font-size: 14px;
}

@media (max-width: 480px) {
    .form-container form {
        padding: 25px;
    }
}
</style>
</html>
