<?php
session_start();

$usuario = $_POST['usuario'];
$senha   = $_POST['senha'];

// login padrão para teste
if($usuario == "admin" && $senha == "12345") {
    $_SESSION['login'] = true; // guarda sessão
    header("Location: dashboard.php"); // vai para a outra tela
    exit;
} else {
    echo "<script>alert('Usuário ou senha incorretos!'); window.location.href='index.php';</script>";
}
?>
