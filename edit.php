<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM dispositivos WHERE id = :id");
$stmt->execute(['id' => $id]);
$dispositivos = $stmt->fetch();

if (!$dispositivos) {
    header('Location: index.php');
    exit;
}

$errors = [];
$imei  = $dispositivos['imei'];
$dispositivo = $dispositivos['dispositivo'];
$modelo = $dispositivos['modelo'];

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
    if ($homologado === '') $errors[] = "Homologado é obrigatório.";
    if ($esim === '') $errors[] = "eSIM é obrigatório.";
    if ($g4 === '') $errors[] = "4G é obrigatório.";
    if ($g5 === '') $errors[] = "5G é obrigatório.";
    if ($voLTE === '') $errors[] = "VoLTE é obrigatório.";

    if (empty($errors)) {
        $sql = "UPDATE dispositivos SET imei = :imei, dispositivo = :dispositivo, modelo = :modelo, homologado = :homologado, esim = :esim, 4G = :4g, 5G = :5g, VoLTE = :volte WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute(['imei' => $imei, 'dispositivo' => $dispositivo, 'modelo' => $modelo, 'homologado' => $homologado, 'esim' => $esim, '4g' => $g4, '5g' => $g5, 'volte' => $voLTE, 'id' => $id]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "IMEI já cadastrado por outro dispositivo.";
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
  <title>CRUD PHP - Editar</title>
  <style>body{font-family:Arial;max-width:600px;margin:30px auto;padding:0 15px;}label{display:block;margin-top:10px;}input[type=text],input[type=email]{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}button{margin-top:12px;padding:8px 12px;border-radius:4px;} .err{color:#c00;}</style>
</head>
<body>
  <h1>Editar Usuário #<?=htmlspecialchars($id)?></h1>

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
    <button type="submit">Atualizar</button>
    <a href="index.php" style="margin-left:10px;">Voltar</a>
  </form>
</body>
</html>