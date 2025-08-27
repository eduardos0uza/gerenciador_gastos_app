<?php
include 'db.php';

if(isset($_POST['salvar'])){
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $categoria = $_POST['categoria']; // captura a categoria selecionada

    $stmt = $pdo->prepare("INSERT INTO lembretes (descricao, data, categoria) VALUES (?, ?, ?)");
    $stmt->execute([$descricao, $data, $categoria]);
    header('Location: lembretes.php');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Adicionar Lembrete</title>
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
input, select, button {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:10px;
    border:none;
    outline:none;
    font-size:16px;
}
select {
    background: rgba(255,255,255,0.15);
    color:#000000;
    -webkit-appearance:none;
    -moz-appearance:none;
    appearance:none;
}
.btn {
    display:inline-block;
    text-align:center;
    padding:10px;
    margin:5px 5px 10px 0;
    border-radius:10px;
    cursor:pointer;
    font-weight:500;
    color:#fff;
    border:none;
    text-decoration:none;
    transition:all 0.3s;
}
.btn:hover { opacity:0.85; }
.btn-adicionar { background:#007BFF; }
.btn-voltar { background:#0056b3; }
</style>
</head>
<body>
<div class="container">
<h1>Adicionar Lembrete</h1>
<form method="POST">
    <input type="text" name="descricao" placeholder="Ex: Pagar conta de luz" required>
    <input type="datetime-local" name="data" required>
    <select name="categoria" required>
        <option value="">Selecione a Categoria</option>
        <option value="Financeiro">Financeiro</option>
        <option value="Trabalho">Trabalho</option>
        <option value="Pessoal">Pessoal</option>
        <option value="Estudos">Estudos</option>
    </select>
    <button type="submit" name="salvar" class="btn btn-adicionar"><i class="fas fa-save"></i> Salvar</button>
    <a href="index.php" class="btn btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>
</form>
</div>
</body>
</html>
