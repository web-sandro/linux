x
^x

f ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;

<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$endereco = trim($_POST["endereco"] ?? "");

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Preencha corretamente o nome e o e-mail.");
}

try {

    if ($id !== false && $id !== null && $id > 0) {

        $sql = "UPDATE clientes
                SET nome = ?, email = ?, telefone = ?, endereco = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $email,
            $telefone,
            $endereco,
            $id

        ]);

    } else {

        $sql = "INSERT INTO clientes
                (nome, email, telefone, endereco)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $email,
            $telefone,
            $endereco
        ]);

    }

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die("Erro ao salvar cliente: " . $e->getMessage());

}
