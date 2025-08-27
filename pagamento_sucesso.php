<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['plano_id'])){
    die("Plano não informado.");
}

$plano_id = intval($_GET['plano_id']);

// Buscar dados do plano
$stmt = $pdo->prepare("SELECT * FROM planos WHERE id = ?");
$stmt->execute([$plano_id]);
$plano = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$plano){
    die("Plano não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pagamento Concluído</title>
</head>
<body>
<h1>Pagamento realizado com sucesso!</h1>
<p>Você agora possui o plano: <strong><?php echo htmlspecialchars($plano['nome']); ?></strong></p>
<p>Limite: R$ <?php echo number_format($plano['limite'],2,',','.'); ?></p>

<a href="index.php">Voltar ao Dashboard</a>
</body>
</html>
