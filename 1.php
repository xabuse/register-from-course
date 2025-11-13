<?php
session_start();

if (!empty($_SESSION['auth']) and !empty($_SESSION['user'])) {
    include_once 'templates/header.php';
    $user = $_SESSION['user'];
    echo "Page, that can only be viewed only when authorized";
} else {
    header("Location: login.php");
}

