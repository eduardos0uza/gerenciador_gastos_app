<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id']) || !isset($_GET['plano_id'])){
    header("Location: planos.php");
    exit;
}

$plano_id = $_GET['plano_id'];

// Atualizar plano do usuário
$stmt = $pdo->prepare("UPDATE usuarios SET plano_id = ? WHERE id = ?");
$stmt->execute([$plano_id, $_SESSION['usuario_id']]);

echo "<h1>Pagamento aprovado!</h1>";
echo "<p>Seu plano foi atualizado com sucesso.</p>";
echo '<a href="index.php">Voltar ao Dashboard</a>';
?>
