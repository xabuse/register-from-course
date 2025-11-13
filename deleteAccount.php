<?php
session_start();
include_once 'templates/header.php';

$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);

$user = $_SESSION['user'];
$query = "SELECT * FROM users WHERE login='$user'";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);
$passwordFromDb = $user['password'];


if (!empty($_POST['password'])) {
    $passwordFromForm = $_POST['password'];

    if (password_verify($passwordFromForm, $passwordFromDb)) {
        $query = "DELETE FROM users WHERE login='$_SESSION[user]'";
        mysqli_query($link, $query);
        unset($_SESSION['auth']);
        unset($_SESSION['user']);
        header("Location: index.php");
    } else {
        echo 'your password incorrect';
    }

}
?>

<p>For deleting your account input password</p>
<form action="" method="POST">
    <input type="password" name="password">
    <input type="submit" name="submit">
</form>

