<?php
session_start();

// bloqueia quem tentar entrar sem login
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel</title>
<link rel="stylesheet" href="style.css">
</head>
<body style="text-align:center; padding-top:100px;">

<h1>Bem-vindo ao painel 👋</h1>
<p>Login realizado com sucesso!</p>

<a href="logout.php">
<button style="margin-top:20px;">Sair</button>
</a>

</body>
</html>
