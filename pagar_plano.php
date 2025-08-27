<?php
session_start();
require 'db.php';
require 'vendor/autoload.php'; // Mercado Pago

MercadoPago\SDK::setAccessToken("APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945");

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Buscar dados do usuário e planos
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

$planos = $pdo->query("SELECT * FROM planos")->fetchAll(PDO::FETCH_ASSOC);

// Criar preferência de pagamento ao selecionar o plano
if(isset($_POST['plano_id'])){
    $plano_id = $_POST['plano_id'];
    
    // Buscar valor do plano
    $stmt = $pdo->prepare("SELECT * FROM planos WHERE id=?");
    $stmt->execute([$plano_id]);
    $plano = $stmt->fetch(PDO::FETCH_ASSOC);

    if($plano){
        $preference = new MercadoPago\Preference();

        $item = new MercadoPago\Item();
        $item->title = "Plano {$plano['nome']}";
        $item->quantity = 1;
        $item->unit_price = (float)$plano['limite'] / 100; // aqui você define o valor real em R$, ex: R$50,00
        $preference->items = array($item);

        $preference->back_urls = array(
            "success" => "confirmar_pagamento.php",
            "failure" => "pagar_plano.php",
            "pending" => "pagar_plano.php"
        );
        $preference->auto_return = "approved";
        $preference->save();

        // Redirecionar para checkout
        header("Location: " . $preference->init_point);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Plano</title>
</head>
<body>
<h1>Alterar Plano</h1>
<p>Plano Atual: <strong><?php echo htmlspecialchars($usuario['plano_nome']); ?></strong></p>

<form method="POST">
    <label>Escolha o novo plano:</label>
    <select name="plano_id" required>
        <?php foreach($planos as $plano): ?>
            <option value="<?php echo $plano['id']; ?>" <?php if($plano['id']==$usuario['plano_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($plano['nome']); ?> (R$ <?php echo number_format($plano['limite']/100,2,',','.'); ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Pagar e Alterar Plano</button>
</form>

<a href="index.php">Voltar ao Dashboard</a>
</body>
</html>
