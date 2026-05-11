<?php

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['ds_email'];
    $senha = $_POST['ds_senha'];

    $sql = "SELECT * FROM tb_usuarios WHERE ds_email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':email', $email);

    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['ds_senha'])) {

        echo "Login realizado com sucesso!";

    } else {

        echo "Email ou senha inválidos.";

    }
}
?>