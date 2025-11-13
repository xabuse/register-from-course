<?php
session_start();

//echo $_GET['login'];
$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);

$query = "DELETE FROM users WHERE login='$_GET[login]'";
mysqli_query($link, $query);
header("Location: /../admin.php");
