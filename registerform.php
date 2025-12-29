<?php
@include 'database.php';

if(isset($_POST['submit'])){

   $name  = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass  = md5($_POST['password']);
   $cpass = md5($_POST['cpassword']);

   // 🔐 FORCER le type utilisateur
   $user_type = 'user';

   // Vérifier si email existe déjà
   $select = "SELECT * FROM user_form WHERE email = '$email'";
   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){
      $error[] = 'User already exists!';
   } else {
      if($pass != $cpass){
         $error[] = 'Passwords do not match!';
      } else {
         $insert = "INSERT INTO user_form (name, email, password, user_type)
                    VALUES ('$name', '$email', '$pass', '$user_type')";
         mysqli_query($conn, $insert);
         header('location: loginform.php');
         exit;
      }
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

<form action="" method="post">
   <h3>register now</h3>

   <?php
   if(isset($error)){
      foreach($error as $error){
         echo '<span class="error-msg">'.$error.'</span>';
      }
   }
   ?>

   <input type="text" name="name" required placeholder="enter your name">
   <input type="email" name="email" required placeholder="enter your email">
   <input type="password" name="password" required placeholder="enter your password">
   <input type="password" name="cpassword" required placeholder="confirm your password">

   <input type="submit" name="submit" value="register now" class="form-btn">
   <p>already have an account? <a href="loginform.php">login now</a></p>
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

/* Container */
.form-container {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

/* Form */
.form-container form {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
}

/* Title */
.form-container form h3 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
    color: #fff;
    letter-spacing: 1px;
}

/* Inputs */
.form-container form input {
    width: 100%;
    padding: 14px;
    margin: 12px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    font-size: 15px;
}

.form-container form input::placeholder {
    color: #999;
}

/* Button */
.form-btn {
    background: #00c6ff;
    background: linear-gradient(to right, #00c6ff, #0072ff);
    color: #fff;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s ease;
}

.form-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 114, 255, 0.4);
}

/* Links */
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

/* Error message */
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

/* Mobile */
@media (max-width: 480px) {
    .form-container form {
        padding: 25px;
    }
}

    </style>
</html>