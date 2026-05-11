<?php

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $nome     = trim($_POST['nm_nome']);
        $endereco = trim($_POST['ds_endereco']);
        $telefone = trim($_POST['nr_telefone']);
        $email    = trim($_POST['ds_email']);

        // criptografa senha
        $senha = password_hash($_POST['ds_senha'], PASSWORD_DEFAULT);

        // checkbox
        $estcivil = isset($_POST['ds_estcivil']) ? 1 : 0;

        $sql = "INSERT INTO tb_usuarios
        (nm_nome, ds_endereco, nr_telefone, ds_email, ds_senha, ds_estcivil)
        VALUES
        (:nome, :endereco, :telefone, :email, :senha, :estcivil)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':estcivil', $estcivil, PDO::PARAM_INT);

        $stmt->execute();

        echo "Usuário cadastrado com sucesso!";

    } catch(PDOException $e) {

        echo "Erro: " . $e->getMessage();
    }
}
?>