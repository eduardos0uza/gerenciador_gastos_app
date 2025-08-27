<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Mês selecionado ou padrão
$mesSelecionado = $_GET['mes'] ?? date('Y-m');
$mesAnterior = date('Y-m', strtotime($mesSelecionado . ' -1 month'));

// Dados do usuário
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
$limitePlano = $usuario['limitePlano'] ?? 0;

// Adicionar gasto
if(isset($_POST['salvar'])){
    $descricao = trim($_POST['descricao']);
    $categoria = trim($_POST['categoria']);
    $valor = floatval($_POST['valor']);

    $stmt = $pdo->prepare("SELECT SUM(valor) as total FROM gastos WHERE usuario_id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $totalAtual = $stmt->fetchColumn() ?: 0;

    if($limitePlano > 0 && ($totalAtual + $valor) > $limitePlano){
        $erroGasto = "Este gasto ultrapassaria o limite do seu plano!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO gastos (usuario_id, descricao, categoria, valor, data) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$_SESSION['usuario_id'], $descricao, $categoria, $valor]);
        header("Location: index.php?mes=$mesSelecionado");
        exit;
    }
}

// Função para buscar gastos
function buscarGastos($pdo, $usuario_id, $mes){
    $stmt = $pdo->prepare("SELECT * FROM gastos WHERE usuario_id = ? AND DATE_FORMAT(data,'%Y-%m') = ? ORDER BY data ASC");
    $stmt->execute([$usuario_id, $mes]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$gastosMesAtual = buscarGastos($pdo, $_SESSION['usuario_id'], $mesSelecionado);
$gastosMesAnterior = buscarGastos($pdo, $_SESSION['usuario_id'], $mesAnterior);

$totalAtual = array_sum(array_column($gastosMesAtual, 'valor'));
$totalAnterior = array_sum(array_column($gastosMesAnterior, 'valor'));
$saldoAtual = $limitePlano - $totalAtual;
$saldoAnterior = $limitePlano - $totalAnterior;

$percentAtual = ($limitePlano>0) ? ($totalAtual/$limitePlano)*100 : 0;
$percentAtual = min($percentAtual,100);

// Cor da barra de progresso
if($percentAtual <= 50){
    $corBarra = '#32cd32';
} elseif($percentAtual <= 80){
    $corBarra = '#ffb347';
} else {
    $corBarra = '#ff4b5c';
}

// Categorias e gastos por dia
$categoriasAtual = ['Alimentação'=>0,'Transporte'=>0,'Lazer'=>0,'Saúde'=>0,'Outros'=>0];
$categoriasAnterior = ['Alimentação'=>0,'Transporte'=>0,'Lazer'=>0,'Saúde'=>0,'Outros'=>0];
$gastosDiaAtual = [];
$gastosDiaAnterior = [];

foreach($gastosMesAtual as $g){
    $cat = $g['categoria'] ?? 'Outros';
    $categoriasAtual[$cat] += $g['valor'];
    $data = date('d/m/Y', strtotime($g['data']));
    $gastosDiaAtual[$data] = ($gastosDiaAtual[$data] ?? 0) + $g['valor'];
}

foreach($gastosMesAnterior as $g){
    $cat = $g['categoria'] ?? 'Outros';
    $categoriasAnterior[$cat] += $g['valor'];
    $data = date('d/m/Y', strtotime($g['data']));
    $gastosDiaAnterior[$data] = ($gastosDiaAnterior[$data] ?? 0) + $g['valor'];
}

// Últimas 5 transações
$stmt = $pdo->prepare("SELECT * FROM gastos WHERE usuario_id = ? ORDER BY data DESC LIMIT 5");
$stmt->execute([$_SESSION['usuario_id']]);
$ultimosGastos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lembretes
$stmt = $pdo->query("SELECT * FROM lembretes ORDER BY data ASC");
$lembretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Dashboard Avançado</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body{font-family:'Segoe UI', sans-serif; margin:0; min-height:100vh; background:linear-gradient(135deg,#1E90FF,#4B6CB7); color:#fff;}
.wrapper{width:100%; max-width:1200px; margin:0 auto; padding:20px;}
header{position:fixed; top:0; left:50%; transform:translateX(-50%); width:100%; max-width:1200px; height:70px; background: rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:space-between; padding:0 20px; border-radius:0 0 15px 15px; box-shadow:0 6px 20px rgba(0,0,0,0.4);}
header h1{font-size:1.5em; margin:0;}
header .actions a{margin-left:15px; padding:8px 14px; border-radius:10px; text-decoration:none; font-weight:bold; color:#fff;}
header .actions a.home{background:#32cd32;}
header .actions a.alterar-plano{background:#ffb347; color:#000;}
header .actions a.logout{background:#ff4b5c;}
.cards{display:flex; gap:20px; flex-wrap:wrap; justify-content:center; margin-top:100px; margin-bottom:20px;}
.card{background: rgba(255,255,255,0.15); padding:20px; border-radius:20px; width:220px; text-align:center; font-weight:bold; font-size:18px; box-shadow:0 8px 25px rgba(0,0,0,0.3);}
.card i{font-size:26px; color:#ffd700; display:block; margin-bottom:8px;}
.card .value{font-size:24px; margin-top:10px;}
.progresso-container{width:100%; background: rgba(255,255,255,0.2); border-radius:15px; height:30px; margin:20px 0 40px; overflow:hidden;}
.progresso-bar{height:100%; border-radius:15px; text-align:center; line-height:30px; color:#000; font-weight:bold; width:0; white-space:nowrap; transition:width 1.5s;}
nav{display:flex; gap:15px; margin-bottom:20px; flex-wrap:wrap; justify-content:center;}
nav button{background: rgba(255,255,255,0.1); border:none; padding:12px 20px; border-radius:12px; cursor:pointer; font-weight:bold; color:#fff;}
nav button.active{background: linear-gradient(135deg,#00c6ff,#0072ff);}
.container{display:none; background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); border-radius:20px; padding:30px; width:100%; box-shadow:0 8px 32px rgba(0,0,0,0.25); margin-bottom:20px;}
.container.active{display:block;}
form input, form select, form button{width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:none; font-size:16px;}
form input, form select{background: rgba(255,255,255,0.1); color:#fff;}
form select{color:#000;background: rgba(255,255,255,0.9);}
form button{background: linear-gradient(135deg,#00c6ff,#0072ff); color:#fff; font-weight:bold; cursor:pointer;}
.erroGasto{color:#ff4b5c; font-weight:bold; margin-bottom:10px;}
table{width:100%; border-collapse: separate; border-spacing:0; margin-top:20px; background: rgba(255,255,255,0.1); backdrop-filter: blur(8px); border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.2);}
th, td{padding:12px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.2); color:#fff;}
th{background: rgba(255,255,255,0.2);}
tr:hover{background: rgba(255,255,255,0.1);}
.tabela-btn{display:inline-block;text-decoration:none;padding:6px 10px;margin-right:5px;border-radius:8px;font-weight:bold;transition:0.3s;color:#fff;}
.tabela-btn.editar{background:#00c6ff;} 
.tabela-btn.excluir{background:#ff4b5c;}
.tabela-btn:hover{opacity:0.85;}
.btn-adicionar{background:#007BFF;}
</style>
</head>
<body>
<div class="wrapper">
<header>
<h1>Olá, <?php echo htmlspecialchars($usuario['nome']); ?>!</h1>
<div class="actions">
<a href="home.php" class="home"><i class="fas fa-home"></i> Início</a>
<a href="alterar_plano.php" class="alterar-plano"><i class="fas fa-layer-group"></i> Alterar Plano</a>
<a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
</div>
</header>

<div class="cards">
<div class="card"><i class="fas fa-wallet"></i>Total Gastos<div class="value">R$ <?php echo number_format($totalAtual,2,',','.'); ?></div></div>
<div class="card"><i class="fas fa-layer-group"></i>Limite Plano<div class="value">R$ <?php echo number_format($limitePlano,2,',','.'); ?></div></div>
<div class="card"><i class="fas fa-coins"></i>Saldo Atual<div class="value">R$ <?php echo number_format($saldoAtual,2,',','.'); ?></div></div>
<div class="card"><i class="fas fa-history"></i>Mês Anterior<div class="value">R$ <?php echo number_format($saldoAnterior,2,',','.'); ?></div></div>
</div>

<div class="progresso-container">
<div id="progresso-bar" class="progresso-bar" data-percent="<?php echo $percentAtual; ?>" data-color="<?php echo $corBarra; ?>">0%</div>
</div>

<form method="GET" style="text-align:center; margin-bottom:20px;">
<label for="mes">Selecione o Mês: </label>
<input type="month" name="mes" id="mes" value="<?php echo $mesSelecionado; ?>">
<button type="submit">Filtrar</button>
</form>

<nav>
<button class="tab-btn active" data-tab="adicionar">Adicionar Gasto</button>
<button class="tab-btn" data-tab="tabela">Tabela de Gastos</button>
<button class="tab-btn" data-tab="graficos">Gráficos</button>
<button class="tab-btn" data-tab="lembretes">Lembretes</button>
</nav>

<div id="adicionar" class="container active">
<form method="POST">
<?php if(isset($erroGasto)) echo '<div class="erroGasto">'.$erroGasto.'</div>'; ?>
<input type="text" name="descricao" placeholder="Descrição do gasto" required>
<select name="categoria" required>
<option value="Alimentação">Alimentação</option>
<option value="Transporte">Transporte</option>
<option value="Lazer">Lazer</option>
<option value="Saúde">Saúde</option>
<option value="Outros">Outros</option>
</select>
<input type="number" step="0.01" name="valor" placeholder="Valor (R$)" required>
<button type="submit" name="salvar">Adicionar Gasto</button>
</form>
</div>

<div id="tabela" class="container">
<table>
<tr><th>Descrição</th><th>Categoria</th><th>Valor</th><th>Data</th><th>Ações</th></tr>
<?php foreach($gastosMesAtual as $gasto): ?>
<tr>
<td><?php echo htmlspecialchars($gasto['descricao']); ?></td>
<td><?php echo htmlspecialchars($gasto['categoria']); ?></td>
<td>R$ <?php echo number_format($gasto['valor'],2,',','.'); ?></td>
<td><?php echo date('d/m/Y', strtotime($gasto['data'])); ?></td>
<td>
<a href="editar.php?id=<?php echo $gasto['id']; ?>" class="tabela-btn editar"><i class="fas fa-edit"></i> Editar</a>
<a href="excluir.php?id=<?php echo $gasto['id']; ?>" class="tabela-btn excluir" onclick="return confirm('Tem certeza?');"><i class="fas fa-trash"></i> Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<div id="graficos" class="container">
<canvas id="graficoPizza"></canvas>
<canvas id="graficoLinha"></canvas>
</div>

<div id="lembretes" class="container">
<a href="adicionar_lembrete.php" class="btn btn-adicionar"><i class="fas fa-plus"></i> Adicionar Lembrete</a>
<table>
<tr><th>Descrição</th><th>Data e Hora</th><th>Ações</th></tr>
<?php foreach($lembretes as $lem): ?>
<tr>
<td><?= htmlspecialchars($lem['descricao']) ?></td>
<td><?= date('d/m/Y H:i', strtotime($lem['data'])) ?></td>
<!-- <td><?= htmlspecialchars($lem['categoria'] ?? 'Não definida') ?></td> -->
<td>
<a href="editar_lembrete.php?id=<?= $lem['id'] ?>" class="tabela-btn editar"><i class="fas fa-edit"></i> Editar</a>
<a href="excluir_lembrete.php?id=<?= $lem['id'] ?>" class="tabela-btn excluir" onclick="return confirm('Tem certeza que deseja excluir?');">
<i class="fas fa-trash"></i> Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</div>

<script>
// Tabs
const tabs = document.querySelectorAll('.tab-btn');
const containers = document.querySelectorAll('.container');
tabs.forEach(tab=>{
    tab.addEventListener('click',()=>{
        tabs.forEach(t=>t.classList.remove('active'));
        containers.forEach(c=>c.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById(tab.dataset.tab).classList.add('active');
    });
});

// Barra de progresso
window.addEventListener('DOMContentLoaded', () => {
    const barra = document.getElementById('progresso-bar');
    const percent = barra.getAttribute('data-percent');
    const cor = barra.getAttribute('data-color');
    setTimeout(() => {
        barra.style.width = percent + '%';
        barra.style.background = cor;
        barra.textContent = Math.round(percent) + '%';
    }, 100);
});

// Gráficos
const ctxPizza = document.getElementById('graficoPizza').getContext('2d');
new Chart(ctxPizza,{
type:'pie',
data:{labels: <?php echo json_encode(array_keys($categoriasAtual)); ?>, datasets:[{data: <?php echo json_encode(array_values($categoriasAtual)); ?>, backgroundColor:['#00c6ff','#0072ff','#ffb347','#ff4b5c','#32cd32']}]},
options:{responsive:true, plugins:{legend:{position:'bottom'}}}
});
const ctxLinha = document.getElementById('graficoLinha').getContext('2d');
new Chart(ctxLinha,{
type:'line',
data:{
labels: <?php echo json_encode(array_keys($gastosDiaAtual)); ?>,
datasets:[
{label:'Mês Atual', data: <?php echo json_encode(array_values($gastosDiaAtual)); ?>, borderColor:'#00c6ff', backgroundColor:'rgba(0,198,255,0.3)', fill:true, tension:0.3, pointBackgroundColor:'#0072ff'},
{label:'Mês Anterior', data: <?php echo json_encode(array_values($gastosDiaAnterior)); ?>, borderColor:'#ffb347', backgroundColor:'rgba(255,179,71,0.3)', fill:true, tension:0.3, pointBackgroundColor:'#ff4b5c'}
]
},
options:{responsive:true, plugins:{legend:{position:'bottom'}}, scales:{y:{beginAtZero:true}}}
});
</script>
</body>
</html>
