<?php
include 'db.php';
$stmt = $pdo->query("SELECT * FROM lembretes ORDER BY data ASC");
$lembretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lembretes</title>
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
    width:550px;
    box-shadow:0 8px 32px rgba(0,0,0,0.2);
    color:#fff;
}
h1 {
    text-align:center;
    margin-bottom:30px;
    font-weight:500;
}

/* Botões */
.btn {
    display:inline-block;
    text-align:center;
    padding:10px 15px;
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
.btn-excluir { background:#E91E63; }

/* Tabela com vidro fosco */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(8px);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    overflow: hidden;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    color: #fff;
}

th {
    background: rgba(255,255,255,0.2);
    border-radius: 0;
}

tr:hover {
    background: rgba(255,255,255,0.1);
}
</style>
</head>
<body>
<div class="container">
<h1>Meus Lembretes</h1>

<!-- Botões -->
<a href="adicionar_lembrete.php" class="btn btn-adicionar"><i class="fas fa-plus"></i> Adicionar Lembrete</a>
<a href="index.php" class="btn btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>

<!-- Tabela -->
<table>
<tr><th>Descrição</th><th>Data e Hora</th><th>Ações</th></tr>
<?php foreach($lembretes as $lem): ?>
<tr>
<td><?= $lem['descricao'] ?></td>
<td><?= date('d/m/Y H:i',strtotime($lem['data'])) ?></td>
<td>
<a href="excluir_lembrete.php?id=<?= $lem['id'] ?>" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir?');"><i class="fas fa-trash-alt"></i> Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
