<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: dashboard.php"); // ou a página principal
    exit;
}

// Buscar gasto atual
$stmt = $pdo->prepare("SELECT * FROM gastos WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['usuario_id']]);
$gasto = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$gasto){
    echo "Gasto não encontrado!";
    exit;
}

// Atualizar gasto
if(isset($_POST['atualizar'])){
    $descricao = trim($_POST['descricao']);
    $categoria = trim($_POST['categoria']);
    $valor = trim($_POST['valor']);

    $stmt = $pdo->prepare("UPDATE gastos SET descricao=?, categoria=?, valor=? WHERE id=? AND usuario_id=?");
    $stmt->execute([$descricao, $categoria, $valor, $id, $_SESSION['usuario_id']]);

    header("Location: dashboard.php"); // volta pra página principal
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Gasto</title>
<style>
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#1E90FF,#4B6CB7);
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
form{
    background: rgba(255,255,255,0.1);
    padding:30px;
    border-radius:20px;
    width:300px;
}
form input, form select, form button{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:none;
    border-radius:10px;
}
form button{
    background:#00c6ff;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}
</style>
</head>
<body>
    <form method="POST">
        <h2>Editar Gasto</h2>
        <input type="text" name="descricao" value="<?php echo htmlspecialchars($gasto['descricao']); ?>" required>
        <select name="categoria" required>
            <option value="Alimentação" <?php if($gasto['categoria']=="Alimentação") echo "selected"; ?>>Alimentação</option>
            <option value="Transporte" <?php if($gasto['categoria']=="Transporte") echo "selected"; ?>>Transporte</option>
            <option value="Lazer" <?php if($gasto['categoria']=="Lazer") echo "selected"; ?>>Lazer</option>
            <option value="Saúde" <?php if($gasto['categoria']=="Saúde") echo "selected"; ?>>Saúde</option>
            <option value="Outros" <?php if($gasto['categoria']=="Outros") echo "selected"; ?>>Outros</option>
        </select>
        <input type="number" step="0.01" name="valor" value="<?php echo $gasto['valor']; ?>" required>
        <button type="submit" name="atualizar">Salvar Alterações</button>
    </form>
</body>
</html>
