<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        setcookie("cor_usuario", $_POST["cor"], time()+3600);
        header("Location: index.php");
        exit();
    }

    $cor_fundo = isset($_COOKIE["cor_usuario"]) ? $_COOKIE["cor_usuario"] : "FFFFFF";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Cookies</title>
</head>
<body style="background-color: <?php echo $cor_fundo; ?>;">
    <h1>Bem-vindo</h1>
    <h2>Preferências do usuário</h2>
    <form method="POST" action="">
        <label for="cor">Escolha a cor desejada: </label>
        <input type="color" name="cor" value="<?php echo $cor_fundo; ?>;"><br><br>
        <button type="submit">Aplicar</button>
    </form>
    <br><br>
    <a href="limpar.php">Restaurar</a>
</body>
</html>