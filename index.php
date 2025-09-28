<?php
require 'db.php';

// pega termo de busca (se existir)
$q = trim($_GET['q'] ?? '');

// se tem busca, filtra
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM dispositivos 
                       WHERE imei LIKE :q1 OR modelo LIKE :q2
                       ORDER BY id DESC");
$stmt->execute(['q1' => "%$q%", 'q2' => "%$q%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM dispositivos ORDER BY id DESC");
}

$dispositivos = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD PHP - Lista</title>
  <style>
    body{font-family:Arial; max-width:900px;margin:30px auto;padding:0 15px;}
    table{width:100%;border-collapse:collapse;margin-top:12px;}
    th,td{padding:8px 10px;border:1px solid #ddd;text-align:left;}
    a.button{display:inline-block;padding:8px 12px;background:#28a745;color:#fff;text-decoration:none;border-radius:4px;}
    a.edit{background:#007bff;padding:6px 10px;color:#fff;border-radius:4px;text-decoration:none;}
    form.inline{display:inline;}
    .danger{background:#dc3545;color:#fff;padding:6px 8px;border:none;border-radius:4px;cursor:pointer;}
    .search-box{margin:15px 0;}
    input[type=text]{padding:6px;border:1px solid #ccc;border-radius:4px;width:250px;}
    button.search-btn{padding:6px 10px;border-radius:4px;border:1px solid #007bff;background:#007bff;color:#fff;cursor:pointer;}
  </style>
</head>
<body>
  <h1>Usuários</h1>
  <a class="button" href="create.php">+ Novo Usuário</a>

  <!-- Formulário de busca -->
  <form method="get" action="" class="search-box">
    <input type="text" name="q" placeholder="Buscar por nome ou email" value="<?=htmlspecialchars($q)?>">
    <button type="submit" class="search-btn">Buscar</button>
    <?php if($q): ?>
      <a href="index.php" style="margin-left:10px;">Limpar</a>
    <?php endif; ?>
  </form>

  <table>
    <thead>
      <tr><th>IMEI</th><th>Dispositivo</th><th>Modelo</th><th>Homologado</th><th>Ações</th></tr>
    </thead>
    <tbody>
      <?php if(count($dispositivos) === 0): ?>
        <tr><td colspan="5">Nenhum usuário encontrado.</td></tr>
      <?php else: ?>
        <?php foreach($dispositivos as $u): ?>
          <tr>
            <td><?=htmlspecialchars($u['imei'])?></td>
            <td><?=htmlspecialchars($u['dispositivo'])?></td>
            <td><?=htmlspecialchars($u['modelo'])?></td>
            <td><?=htmlspecialchars($u['homologado'])?></td>
            <td>
              <a class="edit" href="edit.php?id=<?=urlencode($u['id'])?>">Editar</a>
              <form class="inline" action="delete.php" method="post" onsubmit="return confirm('Deletar este usuário?');">
                <input type="hidden" name="id" value="<?=htmlspecialchars($u['id'])?>">
                <button class="danger" type="submit">Deletar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>