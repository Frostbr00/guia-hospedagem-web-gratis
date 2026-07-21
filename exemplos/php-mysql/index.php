<?php
// Exemplo mínimo de conexão com MySQL usando PDO.
// As credenciais devem vir de variáveis de ambiente, nunca escritas diretamente aqui.
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'meu_banco';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $status = 'Conexão com o banco de dados estabelecida com sucesso.';
} catch (PDOException $e) {
    $status = 'Não foi possível conectar ao banco de dados.';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Exemplo PHP + MySQL</title>
</head>
<body>
  <h1>Exemplo PHP + MySQL</h1>
  <p><?= htmlspecialchars($status) ?></p>
</body>
</html>
