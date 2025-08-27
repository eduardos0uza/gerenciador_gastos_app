<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

// Pegar dados do usuário
$stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                       FROM usuarios u 
                       LEFT JOIN planos p ON u.plano_id = p.id 
                       WHERE u.id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar todos os planos
$planos = $pdo->query("SELECT * FROM planos ORDER BY limite ASC")->fetchAll(PDO::FETCH_ASSOC);

$planoAlterado = false;

// Atualizar plano se form submetido
if(isset($_POST['assinar_plano'])){
    $plano_id = intval($_POST['plano_id']);
    $stmt = $pdo->prepare("UPDATE usuarios SET plano_id = ? WHERE id = ?");
    $stmt->execute([$plano_id, $_SESSION['usuario_id']]);
    $planoAlterado = true;

    // Atualizar info do usuário
    $stmt = $pdo->prepare("SELECT u.*, p.nome AS plano_nome, p.limite AS limitePlano 
                           FROM usuarios u 
                           LEFT JOIN planos p ON u.plano_id = p.id 
                           WHERE u.id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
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
.container{
    width:100%;
    max-width:800px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 8px 32px rgba(0,0,0,0.25);
}
.plano{
    background: rgba(255,255,255,0.15);
    padding:20px;
    border-radius:15px;
    margin-bottom:15px;
    position:relative;
}
.plano h2{margin:0 0 10px 0;}
.plano p{margin:0 0 10px 0;}
.plano button{
    display:inline-block;
    padding:10px 20px;
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}
.plano button:hover{opacity:0.9; transform:scale(1.02);}
a.home-btn{
    display:inline-block; 
    margin-top:15px; 
    padding:10px 20px; 
    color:#fff; 
    border-radius:10px; 
    text-decoration:none; 
    background:#32cd32;
}
/* Badge plano atual */
.badge{
    position:absolute;
    top:15px;
    right:15px;
    background: #32cd32;
    color:#fff;
    font-weight:bold;
    padding:5px 10px;
    border-radius:10px;
    animation: pulse 1.5s infinite;
}
@keyframes pulse{
    0%{transform:scale(1);}
    50%{transform:scale(1.1);}
    100%{transform:scale(1);}
}
/* Modal */
.modal{
    display:none; 
    position:fixed; 
    z-index:999; 
    left:0; top:0; 
    width:100%; 
    height:100%; 
    background: rgba(0,0,0,0.6); 
    justify-content:center; 
    align-items:center;
}
.modal-content{
    background: rgba(255,255,255,0.1); 
    padding:30px; 
    border-radius:20px; 
    width:90%; max-width:400px;
    text-align:center;
}
.modal-content h3{margin-bottom:20px;}
.modal-content button{
    margin-top:10px;
    padding:10px 20px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}
.confirm-btn{background: linear-gradient(135deg,#00c6ff,#0072ff); color:#fff;}
.cancel-btn{background:#ff4b5c; color:#fff; margin-left:10px;}

/* Aviso de sucesso */
#aviso{
    position: fixed;
    top:20px;
    left:50%;
    transform: translateX(-50%);
    background: #32cd32;
    color: #fff;
    padding: 15px 25px;
    border-radius: 15px;
    font-weight:bold;
    display:none;
    box-shadow:0 4px 15px rgba(0,0,0,0.3);
    z-index:1000;
    animation:fadein 0.5s, fadeout 0.5s 3s;
}
@keyframes fadein { from {opacity:0;} to {opacity:1;} }
@keyframes fadeout { from {opacity:1;} to {opacity:0;} }
</style>
</head>
<body>

<h1>Planos Disponíveis</h1>
<p style="text-align:center; margin-bottom:15px;">
    Plano Atual: <strong><?= htmlspecialchars($usuario['plano_nome'] ?? 'Nenhum'); ?></strong> 
    | Limite: R$ <?= number_format($usuario['limitePlano'] ?? 0,2,',','.'); ?>
</p>

<div class="container">
    <?php foreach($planos as $plano): ?>
    <div class="plano">
        <h2><?= htmlspecialchars($plano['nome']); ?></h2>
        <p>Limite de Gastos: R$ <?= number_format($plano['limite'],2,',','.'); ?></p>
        <?php if($usuario['plano_id'] == $plano['id']): ?>
            <div class="badge">Atual</div>
        <?php else: ?>
            <button onclick="abrirModal(<?= $plano['id']; ?>, '<?= htmlspecialchars($plano['nome']); ?>', <?= $plano['limite']; ?>)">Assinar</button>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <a class="home-btn" href="index.php">Voltar ao Dashboard</a>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitulo"></h3>
        <p id="modalPreco"></p>
        <form method="POST">
            <input type="hidden" id="plano_id" name="plano_id" value="">
            <button type="submit" name="assinar_plano" class="confirm-btn">Confirmar</button>
            <button type="button" class="cancel-btn" onclick="fecharModal()">Cancelar</button>
        </form>
    </div>
</div>

<!-- Aviso de sucesso -->
<div id="aviso">Plano alterado com sucesso!</div>

<script>
function abrirModal(id, nome, limite){
    document.getElementById('modalTitulo').textContent = 'Deseja assinar o plano ' + nome + '?';
    document.getElementById('modalPreco').textContent = 'Limite de gastos: R$ ' + limite.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('plano_id').value = id;
    document.getElementById('modal').style.display = 'flex';
}

function fecharModal(){
    document.getElementById('modal').style.display = 'none';
}

// Mostrar aviso de sucesso se o plano foi alterado
<?php if($planoAlterado): ?>
    const aviso = document.getElementById('aviso');
    aviso.style.display = 'block';
    setTimeout(()=>{aviso.style.display='none';}, 3500);
<?php endif; ?>
</script>

</body>
</html>
