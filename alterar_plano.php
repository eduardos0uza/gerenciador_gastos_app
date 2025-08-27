<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Token MercadoPago
$access_token = "APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945";

// Dados do usuário
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar planos
$planosStmt = $pdo->query("SELECT * FROM planos ORDER BY id ASC");
$planos = $planosStmt->fetchAll(PDO::FETCH_ASSOC);

// Seleção de plano
if(isset($_GET['plano'])){
    $plano_id = intval($_GET['plano']);
    $stmt = $pdo->prepare("SELECT * FROM planos WHERE id = ?");
    $stmt->execute([$plano_id]);
    $plano = $stmt->fetch(PDO::FETCH_ASSOC);

    if($plano){
        $preference_data = [
            "items" => [
                [
                    "title" => $plano['nome'],
                    "quantity" => 1,
                    "unit_price" => floatval($plano['preco'])
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/checkout/preferences");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $access_token",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference_data));
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if(isset($result['init_point'])){
            $link_pagamento = $result['init_point'];
        } else {
            $erro = "Erro ao criar pagamento. Por favor, tente novamente.";
        }
    } else {
        $erro = "Plano inválido!";
    }
}

// Função para definir ícone do plano
function getPlanoIcon($nome){
    $nome = strtolower($nome);
    if(strpos($nome,'básico')!==false) return '<i class="fas fa-user"></i>';
    if(strpos($nome,'pro')!==false) return '<i class="fas fa-trophy"></i>';
    if(strpos($nome,'premium')!==false) return '<i class="fas fa-gem"></i>';
    return '<i class="fas fa-star"></i>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Plano</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body{
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg,#1E90FF,#4B6CB7);
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:30px;
    min-height:100vh;
}
h1{
    text-align:center; 
    margin-bottom:30px; 
    font-size:2.5em; 
    text-shadow: 1px 1px 6px rgba(0,0,0,0.4);
}
.planos-container{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
    justify-content:center;
    margin-bottom:30px;
}
.plano-card{
    background: rgba(255,255,255,0.08);
    border-radius:25px;
    padding:25px 20px;
    text-align:center;
    width:260px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.4);
    transition: transform 0.4s, box-shadow 0.4s, background 0.5s;
    position: relative;
}
.plano-card:hover{
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.6);
    background: rgba(255,255,255,0.12);
}
.badge{
    position: absolute;
    top:15px;
    right:15px;
    background: #ffb347;
    color:#000;
    font-weight:bold;
    padding:5px 10px;
    border-radius:12px;
    font-size:0.85em;
    text-transform: uppercase;
    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
}
.plano-card h2{
    margin-bottom:12px;
    font-size:1.6em;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
}
.plano-card p{
    margin-bottom:12px;
    font-weight:bold;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}
.plano-card .descricao{
    font-size:0.95em;
    margin-top:10px;
    color:#e0e0e0;
    text-align:left;
    line-height:1.4em;
}
.plano-card i{
    margin-right:6px;
    color:#ffd700;
}
a.pagamento-btn{
    display:inline-block;
    padding:12px 22px;
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    color:#fff;
    border-radius:15px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
    box-shadow: 0 6px 18px rgba(0,0,0,0.4);
}
a.pagamento-btn:hover{
    transform:scale(1.05);
    opacity:0.95;
    box-shadow: 0 8px 25px rgba(0,0,0,0.5);
}
a.home-btn{
    display:inline-block; 
    margin-top:25px; 
    padding:12px 25px; 
    color:#fff; 
    background:#32cd32; 
    border-radius:15px; 
    text-decoration:none; 
    font-weight:bold;
    box-shadow:0 6px 18px rgba(0,0,0,0.4);
}
a.home-btn:hover{
    transform:scale(1.05);
    opacity:0.95;
    box-shadow:0 8px 25px rgba(0,0,0,0.5);
}
.erro{
    color:#ff4b5c; 
    font-weight:bold; 
    margin-bottom:25px;
    text-align:center;
    font-size:1.15em;
}
</style>
</head>
<body>

<h1>Alterar Plano</h1>

<?php if(isset($erro)) echo '<div class="erro">'.$erro.'</div>'; ?>

<div class="planos-container">
    <?php foreach($planos as $index=>$plano): ?>
        <div class="plano-card">
            <?php if($index == 1): ?>
                <div class="badge">Mais Popular</div>
            <?php endif; ?>
            <h2><?php echo getPlanoIcon($plano['nome']) . ' ' . htmlspecialchars($plano['nome']); ?></h2>
            <p><i class="fas fa-wallet"></i> Limite: R$ <?php echo number_format($plano['limite'],2,',','.'); ?></p>
            <p><i class="fas fa-dollar-sign"></i> Preço: R$ <?php echo number_format($plano['preco'],2,',','.'); ?></p>
            <?php if(!empty($plano['descricao'])): ?>
                <p class="descricao"><?php echo htmlspecialchars($plano['descricao']); ?></p>
            <?php endif; ?>
            <a class="pagamento-btn" href="?plano=<?php echo $plano['id']; ?>">Pagar Plano</a>
        </div>
    <?php endforeach; ?>
</div>

<?php if(isset($link_pagamento)): ?>
    <p style="text-align:center; margin-top:25px;">
        <a class="pagamento-btn" href="<?php echo $link_pagamento; ?>" target="_blank">Clique aqui para concluir o pagamento</a>
    </p>
<?php endif; ?>

<a class="home-btn" href="index.php"><i class="fas fa-home"></i> Voltar ao Dashboard</a>

</body>
</html>
