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

$hash = $user['password'];

if (!empty($_POST['old_password']) and !empty($_POST['new_password'])) {
    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $newPasswordConfirm = $_POST['new_password_confirm'];

    if ($newPassword == $newPasswordConfirm) {

        if (password_verify($oldPassword, $hash)) {
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            $query = "UPDATE users SET password='$newPasswordHash' WHERE login='$_SESSION[user]'";
            mysqli_query($link, $query);
            echo 'password changed';
        } else {
            echo 'old password incorrect';
        }
    } else {
        echo 'password confirmation incorrect';
    }
}
?>

<form action="" method="POST">
    <input name="old_password">
    <input name="new_password">
    <input type="password" name="new_password_confirm">
    <input type="submit" name="submit">
</form>
