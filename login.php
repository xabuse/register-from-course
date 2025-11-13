<?php
session_start();
$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);

if (!empty($_POST['password']) and !empty($_POST['login'])) {
    $login = $_POST['login'];
    $query = "SELECT * FROM users WHERE login='$login'";

    $res = mysqli_query($link, $query);
    $user = mysqli_fetch_assoc($res);

    if (isset($user['password'])) {
        $isPasswordCorrect = password_verify($_POST['password'], $user['password']);

        if ($isPasswordCorrect) {
            $_SESSION['auth'] = true;
            $_SESSION['user'] = $login;
            $_SESSION['status'] = $user['status'];
//        echo 'авторизация успешна';
            header('Location: index.php');
        } else {
            echo "неверный логин или пароль";
        }
    } else {
        echo "неверный логин или пароль";
    }
}
?>

<p>let's login</p>
<form action="" method="POST">
    <input name="login">
    <input name="password" type="password">
    <input type="submit">
</form>
