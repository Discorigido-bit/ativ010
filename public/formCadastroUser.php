<?php
session_start();
require "../app/functions.php";
$dataFile = "../app/users.json";
$itens = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['username'])) ?? '';
    $password = htmlspecialchars(trim($_POST['password'])) ?? '';

    if (!isset($username) || !isset($password) || empty($username)  || empty($password)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: cadastrousu.php");
        exit;
    }

    $novo = [
        "username" => $username,
        "password" => password_hash($password,PASSWORD_DEFAULT),
    ];

    $itens[] = $novo;
    saveJson($dataFile, $itens);
    header("Location: formLogin.php");
    exit;
}