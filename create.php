<?php
require 'db.php';

$errors = [];
$imei = '';
$dispositivo = '';
$modelo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imei  = trim($_POST['imei'] ?? '');
    $dispositivo = trim($_POST['dispositivo'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $homologado = trim($_POST['homologado'] ?? '');
    $esim = trim($_POST['esim'] ?? '');
    $g4 = trim($_POST['4G'] ?? '');
    $g5 = trim($_POST['5G'] ?? '');
    $voLTE = trim($_POST['VoLTE'] ?? '');

    if ($imei === '') $errors[] = "IMEI é obrigatório.";
    if ($dispositivo === '') $errors[] = "Dispositivo é obrigatório.";
    if ($modelo === '') $errors[] = "Modelo é obrigatório.";


    if (empty($errors)) {
        $sql = "INSERT INTO dispositivos (imei, dispositivo, modelo, homologado, esim, 4G, 5G, VoLTE) VALUES (:imei, :dispositivo, :modelo, :homologado, :esim, :4g, :5g, :volte)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute(['imei' => $imei, 'dispositivo' => $dispositivo, 'modelo' => $modelo, 'homologado' => $homologado, 'esim' => $esim, '4g' => $g4, '5g' => $g5, 'volte' => $voLTE]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            // Se IMEI já existe, irá lançar erro por UNIQUE
            if ($e->getCode() == 23000) {
                $errors[] = "IMEI já cadastrado.";
            } else {
                $errors[] = "Erro no banco de dados.";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD PHP - Criar</title>
  <style>body{font-family:Arial;max-width:600px;margin:30px auto;padding:0 15px;}label{display:block;margin-top:10px;}input[type=text],input[type=email]{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}button{margin-top:12px;padding:8px 12px;border-radius:4px;} .err{color:#c00;}</style>
</head>
<body>
  <h1>Novo Usuário</h1>
  <?php if($errors): ?>
    <div class="err">
      <ul>
        <?php foreach($errors as $err): ?><li><?=htmlspecialchars($err)?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="">
    <label>IMEI
      <input type="text" name="imei" value="<?=htmlspecialchars($imei)?>">
    </label>
    <label>Dispositivo
      <input type="text" name="dispositivo" value="<?=htmlspecialchars($dispositivo)?>">
    </label>
    <label>Modelo
      <input type="text" name="modelo" value="<?=htmlspecialchars($modelo)?>">
    </label>
    <label for="homologado">Homologado</label>
    <input type="radio" id="radio1" name="homologado" value="sim" checked> Sim
    <input type="radio" id="radio2" name="homologado" value="nao"> Não
    <br><br>
    <label for="esim">eSIM</label>
    <input type="radio" id="radio3" name="esim" value="sim" checked> Sim
    <input type="radio" id="radio4" name="esim" value="nao"> Não
    <br><br>
    <label for="4G">4G</label>
    <input type="radio" id="radio5" name="4G" value="sim" checked> Sim
    <input type="radio" id="radio6" name="4G" value="nao"> Não
    <br><br>
    <label for="5G">5G</label>
    <input type="radio" id="radio7" name="5G" value="sim" checked> Sim
    <input type="radio" id="radio8" name="5G" value="nao"> Não
    <br><br>
    <label for="VoLTE">VoLTE</label>
    <input type="radio" id="radio1" name="VoLTE" value="sim" checked> Sim
    <input type="radio" id="radio2" name="VoLTE" value="nao"> Não
    <br><br>


    <button type="submit">Salvar</button>
    <a href="index.php" style="margin-left:10px;">Voltar</a>
  </form>
</body>
</html>