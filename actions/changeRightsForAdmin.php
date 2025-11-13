<?php
session_start();

$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);

if (!empty($_GET['login']) and !empty($_GET['status'])) {
    if ($_GET['status'] === 'admin') {
        $query = "UPDATE users SET status='user' WHERE login='$_GET[login]'";
        mysqli_query($link, $query);
    } elseif ($_GET['status'] === 'user') {
        $query = "UPDATE users SET status='admin' WHERE login='$_GET[login]'";
        mysqli_query($link, $query);
    }
    header("Location: /../admin.php");
}