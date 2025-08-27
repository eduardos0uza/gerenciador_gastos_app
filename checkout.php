<?php
session_start();
require 'db.php';
require 'vendor/autoload.php'; // Certifique-se de ter o composer com MercadoPago SDK

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Configurar token Mercado Pago
MercadoPago\SDK::setAccessToken('APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945');

// Buscar dados do usuário
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Planos disponíveis com preço real
$planos = [
    ['id'=>1, 'nome'=>'Básico', 'limite'=>1000, 'preco'=>20.00],
    ['id'=>2, 'nome'=>'Premium', 'limite'=>5000, 'preco'=>50.00],
    ['id'=>3, 'nome'=>'Master', 'limite'=>10000, 'preco'=>100.00],
    ['id'=>4, 'nome'=>'Ilimitado', 'limite'=>100000000, 'preco'=>200.00],
];

// Criar preferência se usuário clicar em pagar
$erroPagamento = "";
$init_point = "";
if(isset($_GET['plano_id'])){
    $plano_id = intval($_GET['plano_id']);
    $plano = array_filter($planos, fn($p)=>$p['id']==$plano_id);
    if($plano){
        $plano = array_values($plano)[0];

        $preference = new MercadoPago\Preference();

        $item = new MercadoPago\Item();
        $item->title = $plano['nome'];
        $item->quantity = 1;
        $item->unit_price = (float)$plano['preco']; // Preço real do plano

        $preference->items = array($item);

        // URLs de retorno
        $preference->back_urls = array(
            "success" => "http://localhost/gerenciador_gastos_app/planos.php",
            "failure" => "http://localhost/gerenciador_gastos_app/planos.php",
            "pending" => "http://localhost/gerenciador_gastos_app/planos.php"
        );

        $preference->auto_return = "approved";

        try{
            $preference->save();
            $init_point = $preference->init_point;
        } catch(Exception $e){
            $erroPagamento = "Erro ao criar pagamento: ".$e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Planos</title>
<style>
body{
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
    min-height:100vh;
    background: linear-gradient(135deg,#1E90FF,#4B6CB7);
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:20px;
}
h1{text-align:center; margin-bottom:20px;}
.plano-card{
    background: rgba(255,255,255,0.08);
    padding:20px;
    border-radius:20px;
    width:300px;
    margin:10px;
    text-align:center;
    box-shadow:0 8px 32px rgba(0,0,0,0.25);
}
.plano-card button{
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    border:none;
    color:#fff;
    padding:12px 20px;
    border-radius:12px;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}
.plano-card button:hover{opacity:0.9; transform:scale(1.05);}
a.home-btn{display:inline-block; margin-top:15px; padding:10px 20px; color:#fff; border-radius:10px; text-decoration:none; background:#32cd32;}
.erroPagamento{color:#ff4b5c; font-weight:bold; margin-top:15px;}
.container-planos{display:flex; flex-wrap:wrap; justify-content:center; gap:20px;}
</style>
</head>
<body>
<h1>Escolha seu Plano</h1>

<?php if($erroPagamento) echo '<div class="erroPagamento">'.$erroPagamento.'</div>'; ?>

<div class="container-planos">
<?php foreach($planos as $plano): ?>
    <div class="plano-card">
        <h2><?php echo htmlspecialchars($plano['nome']); ?></h2>
        <p>Limite: R$ <?php echo number_format($plano['limite'],2,',','.'); ?></p>
        <p>Preço: R$ <?php echo number_format($plano['preco'],2,',','.'); ?></p>
        <a href="?plano_id=<?php echo $plano['id']; ?>"><button>Pagar</button></a>
    </div>
<?php endforeach; ?>
</div>

<?php if($init_point): ?>
    <script>window.location.href = "<?php echo $init_point; ?>";</script>
<?php endif; ?>

<a class="home-btn" href="index.php">Voltar</a>
</body>
</html>
