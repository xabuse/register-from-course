<?php
session_start();
include_once 'templates/header.php';

if (!empty($_SESSION['auth']) and !empty($_SESSION['user'])) {
    echo 'профиль типа <br>';
    echo $_SESSION['user'] . '<br>';
    echo '<a href="changePassword.php">change password</a><br>';
    echo '<a href="deleteAccount.php">delete account</a>';

} else {
    header("Location: login.php");
}