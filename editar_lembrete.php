<?php
include 'db.php';

if(!isset($_GET['id'])){
    header('Location: lembretes.php');
    exit;
}

$id = intval($_GET['id']);

// Buscar lembrete
$stmt = $pdo->prepare("SELECT * FROM lembretes WHERE id = ?");
$stmt->execute([$id]);
$lembrete = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$lembrete){
    header('Location: lembretes.php');
    exit;
}

// Atualizar lembrete
if(isset($_POST['salvar'])){
    $descricao = trim($_POST['descricao']);
    $data = $_POST['data'];

    $stmt = $pdo->prepare("UPDATE lembretes SET descricao = ?, data = ? WHERE id = ?");
    $stmt->execute([$descricao, $data, $id]);
    
    header('Location: lembretes.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Lembrete</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family:'Arial',sans-serif;
    background:linear-gradient(135deg,#1e90ff,#00bfff);
    display:flex;
    justify-content:center;
    padding:50px 0;
    margin:0;
}
.container {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:40px;
    width:400px;
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    color:#fff;
}
h1 {
    text-align:center;
    margin-bottom:30px;
    font-weight:500;
}
input, button {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:10px;
    border:none;
    outline:none;
    font-size:16px;
}
button {
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    transition:all 0.3s;
}
button:hover {opacity:0.85;}
.btn-voltar {
    display:inline-block;
    background:#0056b3;
    text-align:center;
    padding:10px;
    border-radius:10px;
    text-decoration:none;
    color:#fff;
    font-weight:bold;
    margin-top:10px;
    text-align:center;
}
</style>
</head>
<body>
<div class="container">
<h1>Editar Lembrete</h1>
<form method="POST">
    <input type="text" name="descricao" placeholder="Descrição do lembrete" required value="<?= htmlspecialchars($lembrete['descricao']); ?>">
    <input type="datetime-local" name="data" required value="<?= date('Y-m-d\TH:i', strtotime($lembrete['data'])); ?>">
    <button type="submit" name="salvar"><i class="fas fa-save"></i> Salvar Alterações</button>
</form>
<a href="lembretes.php" class="btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>
</div>
</body>
</html>
