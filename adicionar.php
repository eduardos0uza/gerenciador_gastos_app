<?php
session_start();
include 'db.php';

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['salvar'])){
    $descricao = $_POST['descricao'];
    $categoria = $_POST['categoria'];
    $valor = $_POST['valor'];

    // Pegar id do usuário logado
    $usuario = $_SESSION['usuario'];
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nome = ?");
    $stmt->execute([$usuario]);
    $usuario_id = $stmt->fetchColumn();

    if($usuario_id){
        $stmt = $pdo->prepare("INSERT INTO gastos (descricao, categoria, valor, usuario_id) VALUES (?,?,?,?)");
        $stmt->execute([$descricao,$categoria,$valor,$usuario_id]);
        header('Location: index.php');
        exit;
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Adicionar Gasto</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(135deg, #1E90FF, #4B6CB7);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    color: #fff;
}
.container {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 40px;
    width: 400px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.25);
}
h1 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
}
input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.1);
    color: #fff;
    font-size: 16px;
}
input::placeholder {
    color: rgba(255,255,255,0.7);
}
select {
    color: #000; /* Categoria mais visível */
    background: rgba(255,255,255,0.9);
}
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    transition: 0.3s ease;
}
.btn:hover {
    opacity: 0.85;
    transform: scale(1.02);
}
.btn-salvar {
    background: #00BCD4;
}
.btn-voltar {
    background: #607D8B;
}
.error {
    color: #ff6b6b;
    text-align: center;
    margin-bottom: 15px;
    font-weight: 500;
}
</style>
</head>
<body>
<div class="container">
<h1>Adicionar Gasto</h1>
<?php if(isset($erro)) echo "<p class='error'>$erro</p>"; ?>
<form method="POST">
    <input type="text" name="descricao" placeholder="Descrição do gasto" required>
    <select name="categoria" required>
        <option>Alimentação</option>
        <option>Transporte</option>
        <option>Lazer</option>
        <option>Saúde</option>
        <option>Outros</option>
    </select>
    <input type="number" step="0.01" name="valor" placeholder="Valor (R$)" required>
    <div style="display:flex; gap:10px; justify-content:center;">
        <button type="submit" name="salvar" class="btn btn-salvar"><i class="fas fa-save"></i> Salvar</button>
        <a href="index.php" class="btn btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>
</form>
</div>
</body>
</html>
