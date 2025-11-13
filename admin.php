<?php
session_start();

$servername = "db";
$username = "root";
$password = "1234";
$dbname = "xd";

$link = new mysqli($servername, $username, $password, $dbname);
$query = "SELECT * FROM users";
$user = mysqli_fetch_all(mysqli_query($link, $query));

if (!empty($_SESSION['status'])) {
    if ($_SESSION['status'] === 'admin') {
        include_once 'templates/header.php';
//  <tr>
//    <td>login</td>
//    <td>status</td>
//  </tr>
        echo '<table style="border: 1px solid;">';
        foreach ($user as $elem) {
            if ($elem[1] !== $_SESSION['user']) {
                if ($elem[3] === 'admin') {
                    $color = 'red';
                } elseif ($elem[3] === 'user') {
                    $color = 'green';
                }
                echo '<tr>';
                echo "<td style=\"border: 1px solid; border-color: $color\">$elem[1]</td>";
                echo "<td style=\"border: 1px solid; border-color: $color\">$elem[3]</td>";
                echo "<td style=\"border: 1px solid; border-color: $color\"><a href=\"/actions/deleteForAdmin.php?login=$elem[1]\">delete</a></td>";
                echo "<td style=\"border: 1px solid; border-color: $color\"><a 
                        href=\"/actions/changeRightsForAdmin.php?login=$elem[1]&status=$elem[3]\">change rights</a></td>";
                echo '</tr>';
            }
        }
        echo '</table>';
    } else {
        header('Location: index.php');
    }
}
?>




