<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h1>Página de Cadastro</h1>

    <?php
        if (isset($_SESSION['error'])) {
            ?>
                <p style="color:red"><?= $_SESSION['error'] ?></p>
            <?php
        }
        unset($_SESSION['error']);
    ?>

    <form action="formCadastroUser.php" method="post" onsubmit="return validar()" id="formusu">
        <input type="text" name="username" placeholder="Usuário"><br><br>
        <input type="password" name="password" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>