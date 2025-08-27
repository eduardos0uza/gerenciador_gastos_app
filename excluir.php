<?php
session_start();
require 'db.php'; // conexão com o banco

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Excluir gasto do usuário
    $stmt = $pdo->prepare("DELETE FROM gastos WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $_SESSION['usuario_id']]);
}

// Redireciona de volta para o index
header("Location: index.php");
exit;
