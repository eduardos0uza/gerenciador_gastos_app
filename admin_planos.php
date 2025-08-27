<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Token de acesso do MercadoPago
$access_token = "APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945";

// Pegar dados do usuário
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar planos disponíveis
$planosStmt = $pdo->query("SELECT * FROM planos ORDER BY id ASC");
$planos = $planosStmt->fetchAll(PDO::FETCH_ASSOC);

// Se selecionou um plano para pagamento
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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Plano</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    margin: 0;
    padding: 50px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg,#1E90FF,#4B6CB7);
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
}
h1 {
    font-size: 2.8rem;
    margin-bottom: 40px;
    text-align: center;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.4);
}
.planos-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    perspective: 1200px;
}
.plano-card {
    background: rgba(255,255,255,0.12);
    border-radius: 25px;
    padding: 30px 25px;
    text-align: center;
    width: 280px;
    box-shadow: 0 12px 45px rgba(0,0,0,0.4);
    transition: transform 0.5s ease, box-shadow 0.5s ease, background 0.4s ease, border 0.3s ease;
    position: relative;
    border: 1px solid rgba(255,255,255,0.2);
    cursor: pointer;
}
.plano-card:hover {
    transform: rotateY(10deg) translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    background: rgba(255,255,255,0.25);
}
.plano-card.active {
    border: 2px solid #00ffff;
    box-shadow: 0 25px 65px rgba(0,255,255,0.5);
    background: rgba(0,255,255,0.15);
    transform: rotateY(0deg) translateY(-5px) scale(1.05);
}
.plano-card h2 {
    font-size: 1.7rem;
    margin-bottom: 10px;
}
.plano-card p {
    font-size: 1.05rem;
    margin-bottom: 12px;
    color: #f0f0f0;
}
.badge-atual {
    position: absolute;
    top: -12px;
    right: -12px;
    background: #32cd32;
    color: #fff;
    font-weight: bold;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.95rem;
    box-shadow: 0 3px 10px rgba(0,0,0,0.4);
}
a.pagamento-btn {
    display: inline-block;
    padding: 14px 26px;
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    color: #fff;
    border-radius: 15px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.4s ease;
    box-shadow: 0 5px 18px rgba(0,0,0,0.25);
}
a.pagamento-btn:hover {
    transform: scale(1.08) translateY(-3px);
    opacity: 0.95;
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}
a.home-btn {
    display: inline-block;
    margin-top: 30px;
    padding: 14px 28px;
    color: #fff;
    background: #32cd32;
    border-radius: 15px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
a.home-btn:hover {
    background: #28a428;
    transform: scale(1.05);
}
.erro {
    text-align: center;
    color: #ff4b5c;
    font-weight: bold;
    margin-bottom: 25px;
    font-size: 1.15rem;
}
.plano-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #00ffff;
    transition: transform 0.4s ease, color 0.4s ease;
}
.plano-card:hover .plano-icon {
    transform: rotate(15deg) scale(1.2);
    color: #ffeb3b;
}
.preco {
    font-size: 1.25rem;
    font-weight: bold;
    background: rgba(255,255,255,0.1);
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.4s ease;
}
.plano-card:hover .preco {
    background: rgba(255,255,255,0.25);
    color: #00ffff;
}
@media(max-width: 650px){
    .plano-card { width: 100%; }
}
</style>
</head>
<body>

<h1>Alterar Plano</h1>

<?php if(isset($erro)) echo '<div class="erro">'.$erro.'</div>'; ?>

<div class="planos-container">
    <?php foreach($planos as $plano): ?>
        <div class="plano-card" data-plano="<?php echo $plano['id']; ?>">
            <?php if($usuario['plano_id'] == $plano['id']): ?>
                <div class="badge-atual">Atual</div>
            <?php endif; ?>
            <div class="plano-icon">
                <?php
                switch(strtolower($plano['nome'])){
                    case 'iniciante': echo '<i class="bi bi-star"></i>'; break;
                    case 'intermediário': echo '<i class="bi bi-star-half"></i>'; break;
                    case 'avançado': echo '<i class="bi bi-stars"></i>'; break;
                    default: echo '<i class="bi bi-card-checklist"></i>'; break;
                }
                ?>
            </div>
            <h2><?php echo htmlspecialchars($plano['nome']); ?></h2>
            <p><strong>Limite:</strong> R$ <?php echo number_format($plano['limite'],2,',','.'); ?></p>
            <p class="preco"><strong>Preço:</strong> R$ <?php echo number_format($plano['preco'],2,',','.'); ?></p>
            <a class="pagamento-btn" href="?plano=<?php echo $plano['id']; ?>">Pagar Plano</a>
        </div>
    <?php endforeach; ?>
</div>

<?php if(isset($link_pagamento)): ?>
    <p style="text-align:center; margin-top:30px;">
        <a class="pagamento-btn" href="<?php echo $link_pagamento; ?>" target="_blank">
            Clique aqui para concluir o pagamento
        </a>
    </p>
<?php endif; ?>

<a class="home-btn" href="index.php">Voltar ao Dashboard</a>

<script>
// Efeito de seleção do plano clicado
const cards = document.querySelectorAll('.plano-card');
cards.forEach(card => {
    card.addEventListener('click', () => {
        cards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
    });
});
</script>

</body>
</html>
