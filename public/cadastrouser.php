<?php
session_start();
require "../app/functions.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['usuario'])) ?? '';
    $password = htmlspecialchars(trim($_POST['senha'])) ?? '';

    if (findUser($username, $password)) {
        $_SESSION['Cadastrado'] = true;
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['error'] = "Tente de novo";
        header("Location: cadastrousu.php");
        exit;
    }
}