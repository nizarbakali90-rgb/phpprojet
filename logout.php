<?php
session_start();
session_unset();
session_destroy();
header("Location: navigateur.php"); // page publique
exit;
?>