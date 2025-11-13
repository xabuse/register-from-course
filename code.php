<?php
session_start();

if (!empty($_SESSION['auth']) and !empty($_SESSION['user'])) {
    include_once 'templates/header.php';
    echo '<a href="logout.php">logout.php</a> <br>';
    echo '<a href="1.php">1.php</a><br>';
    echo '<a href="profile.php">profile.php</a><br>';
    echo '<a href="admin.php">for admins</a>';
} else {
    echo 'Ты не авторизован <br>';
    echo '<a href="login.php">login.php</a><br>';
    echo '<a href="register.php">register.php</a>';
}
?>

