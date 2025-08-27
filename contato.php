<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $mensagem = $_POST['mensagem'];

    // Inserir no banco
    $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, telefone, mensagem, data) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$nome, $email, $telefone, $mensagem]);

    // Redirecionar ou mensagem de sucesso
    header('Location: home.php?success=1');
    exit;
}
?>
