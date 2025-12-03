<?php
session_start();
if(isset($_SESSION['user'])){
    header("LOcation login.php");
    exit;
}
?>
<h1>Xush kelibsiz: <?= $_SESSION['user'] ?></h1>