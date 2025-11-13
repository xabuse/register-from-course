<?php
session_start();
$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);

if (!empty($_POST['login']) and !empty($_POST['password'])) {
    if ($_POST['password'] == $_POST['confirm']) {
        $login = $_POST['login'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $query = "SELECT * FROM users WHERE login='$login'";
        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

        if (empty($user)) {
            $query = "INSERT INTO users SET login='$login', password='$password', status='user'";
            mysqli_query($link, $query);

            $_SESSION['auth'] = true;
            $_SESSION['user'] = $login;
            $_SESSION['status'] = 'user';
//            echo 'авторизация успешна';
            header('Location: index.php');
        } else {
            echo '<br> login is already taken';
        }
    } else {
        echo '<br>passwords are not same';
    }
}
?>

<p>let's register</p>
<form action="" method="POST">
    <input name="login">
    <input type="password" name="password">
    <input type="password" name="confirm">
    <input type="submit">
</form>


