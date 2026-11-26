
<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=loja;charset=utf8mb4",
    "loja",
    "loja",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $cidade = trim($_POST["cidade"] ?? "");

    if ($nome !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $sql = "INSERT INTO clientes
                (nome, email, telefone, cidade)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $telefone, $cidade]);

        $mensagem = "Cliente cadastrado com sucesso!";
    } else {
        $mensagem = "Informe um nome e um e-mail válido.";
    }
}

$clientes = $pdo->query(
    "SELECT * FROM clientes ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Clientes</title>
<style>
body {
    font-family: Arial;
    background: #f0f2f5;
    padding: 30px;
}
.container {
    background: white;
    max-width: 900px;
    margin: auto;
    padding: 25px;
    border-radius: 10px;
}
input {
    width: 95%;
    padding: 10px;
    margin: 7px 0;
}
button {
    background: #0875d1;
    color: white;
    padding: 12px 25px;
    border: none;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}
th {
    background: #0875d1;
    color: white;
}
</style>
</head>
<body>

<div class="container">

<h1>Cadastro de Clientes</h1>

<p><?= htmlspecialchars($mensagem) ?></p>

<form method="POST">
    <input name="nome" placeholder="Nome do cliente" required>
    <input name="email" type="email" placeholder="E-mail" required>
    <input name="telefone" placeholder="Telefone">
    <input name="cidade" placeholder="Cidade">
    <button type="submit">Cadastrar Cliente</button>
</form>

<h2>Clientes cadastrados</h2>

<table>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>E-mail</th>
    <th>Telefone</th>
    <th>Cidade</th>
</tr>

<?php foreach ($clientes as $cliente): ?>
<tr>
    <td><?= (int)$cliente["id"] ?></td>
    <td><?= htmlspecialchars($cliente["nome"]) ?></td>
    <td><?= htmlspecialchars($cliente["email"]) ?></td>
    <td><?= htmlspecialchars($cliente["telefone"] ?? "") ?></td>
    <td><?= htmlspecialchars($cliente["cidade"] ?? "") ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>
</body>
</html>

