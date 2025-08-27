<?php
session_start();
require 'db.php';

$access_token = "APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945";

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Pegar dados do usuário e plano atual
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano FROM usuarios u LEFT JOIN planos p ON u.plano_id = p.id WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar todos os planos
$planos = $pdo->query("SELECT * FROM planos")->fetchAll(PDO::FETCH_ASSOC);

// Se escolher plano (via GET)
if(isset($_GET['plano'])){
    $plano_id = $_GET['plano'];

    // Pegar dados do plano escolhido
    $stmt = $pdo->prepare("SELECT * FROM planos WHERE id = ?");
    $stmt->execute([$plano_id]);
    $plano = $stmt->fetch(PDO::FETCH_ASSOC);

    if($plano){
        // Criar preferência de pagamento
        $preference_data = [
            "items" => [
                [
                    "title" => "Plano ".$plano['nome'],
                    "quantity" => 1,
                    "unit_price" => 1.00 // coloque o valor real do plano aqui
                ]
            ],
            "payer" => ["email" => $usuario['email']],
            "back_urls" => [
                "success" => "http://localhost/gerenciador_gastos_app/sucesso.php?plano_id=".$plano['id'],
                "failure" => "http://localhost/gerenciador_gastos_app/falha.php",
                "pending" => "http://localhost/gerenciador_gastos_app/pendente.php"
            ],
            "auto_return" => "approved"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/checkout/preferences");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer ".$access_token
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if(isset($result['init_point'])){
            header("Location: ".$result['init_point']);
            exit;
        } else {
            echo "Erro ao criar preferência de pagamento:";
            echo "<pre>"; print_r($result); echo "</pre>";
            exit;
        }
    } else {
        die("Plano não encontrado!");
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Meus Planos</title>
<style>
body{font-family:sans-serif; background:#f0f0f0; padding:20px;}
h1{color:#333;}
.plano{background:#fff; padding:15px; margin:10px 0; border-radius:10px;}
.plano-atual{border:2px solid #32cd32;}
button{padding:10px 20px; background:#0072ff; color:#fff; border:none; border-radius:8px; cursor:pointer;}
button:hover{opacity:0.9;}
</style>
</head>
<body>

<h1>Planos Disponíveis</h1>
<p>Seu plano atual: <strong><?php echo htmlspecialchars($usuario['plano_nome'] ?? 'Nenhum'); ?></strong></p>

<?php foreach($planos as $plano_item): ?>
<div class="plano <?php if($usuario['plano_id']==$plano_item['id']) echo 'plano-atual'; ?>">
    <h3><?php echo htmlspecialchars($plano_item['nome']); ?></h3>
    <p>Limite: R$ <?php echo number_format($plano_item['limite'],2,',','.'); ?></p>
    <?php if($usuario['plano_id']!=$plano_item['id']): ?>
        <a href="?plano=<?php echo $plano_item['id']; ?>"><button>Escolher este plano</button></a>
    <?php else: ?>
        <p>Plano Atual</p>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<a href="index.php"><button>Voltar</button></a>

</body>
</html>
