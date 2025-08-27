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
$usuario_id = $_SESSION['usuario_id'];

// Buscar dados do plano
$stmt = $pdo->prepare("SELECT * FROM planos WHERE id = ?");
$stmt->execute([$plano_id]);
$plano = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$plano){
    die("Plano não encontrado.");
}

// Confirmar pagamento (simulado)
if(isset($_POST['confirmar'])){
    $stmt = $pdo->prepare("UPDATE usuarios SET plano_id = ? WHERE id = ?");
    $stmt->execute([$plano_id, $usuario_id]);
    header("Location: pagamento_sucesso.php?plano_id=$plano_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pagamento do Plano</title>
</head>
<body>
<h1>Você escolheu o plano: <?php echo htmlspecialchars($plano['nome']); ?></h1>
<p>Valor: R$ <?php echo number_format($plano['limite'],2,',','.'); ?></p>

<form method="POST">
    <button type="submit" name="confirmar">Confirmar Pagamento</button>
</form>

<a href="planos.php">Voltar</a>
</body>
</html>
