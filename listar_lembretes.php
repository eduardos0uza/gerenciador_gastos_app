<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM lembretes ORDER BY data ASC");
$lembretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Meus Lembretes</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container glass">
<h1>Meus Lembretes</h1>
<a href="adicionar_lembrete.php" class="btn"><i class="fas fa-plus"></i> Adicionar Lembrete</a>
<table>
<tr>
<th>Descrição</th>
<th>Data e Hora</th>
<th>Ações</th>
</tr>
<?php foreach($lembretes as $l): ?>
<tr>
<td><?= htmlspecialchars($l['descricao']) ?></td>
<td><?= date('d/m/Y H:i', strtotime($l['data'])) ?></td>
<td>
<a href="excluir_lembrete.php?id=<?= $l['id'] ?>" class="btn btn-excluir" onclick="return confirm('Deseja excluir este lembrete?');">
<i class="fas fa-trash-alt"></i> Excluir
</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
