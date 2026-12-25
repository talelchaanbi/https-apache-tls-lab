<?php
$login    = isset($_POST['login'])    ? $_POST['login']    : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($login == "talel" && $password == "talelpass") {
    echo "bienvenue talel";
} else {
    echo "authentification refusée!";
}
?>
