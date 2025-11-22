<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar Palestrante</title>
</head>
<body>

    <?php include("conexao.php"); ?>

<h2>Novo Palestrante</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br><br>
    Formação: <input type="text" name="formacao"><br><br>
    Empresa: <input type="text" name="empresa"><br><br>
    Email: <input type="email" name="email"><br><br>
    Bio: <textarea name="bio_resumida"></textarea><br><br>
    <button type="submit">Salvar</button>
</form>

<?php
if ($_POST) {
    $nome = $_POST['nome'];
    $formacao = $_POST['formacao'];
    $empresa = $_POST['empresa'];
    $email = $_POST['email'];
    $bio = $_POST['bio_resumida'];

    $sql = "INSERT INTO palestrante (nome, formacao, empresa, bio_resumida, email)
            VALUES ('$nome', '$formacao', '$empresa', '$bio', '$email')";

    if ($conn->query($sql)) {
        echo "Palestrante cadastrado com sucesso!";
        echo "<br><a href='index.php'>Voltar</a>";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
</head>

<body>
    <br>
    <?php

    $nome = $_POST["txtNome"];
    $formacao = $_POST["txtFormacao"];
    $empresa = $_POST["txtEmpresa"];
    $bio_resumida = $_POST["txtBiografia"];
    $email = $_POST["txtEmail"];

    // Prepara a instrução SQL
    // Os '?' são parametros para os dados
    $sql = "INSERT INTO palestrante (nome, formacao, empresa, bio_resumida, email) VALUES (?, ?, ?, ?, ?)";

    // Prepara o comando
    $comando = $conexao->prepare($sql);


    // Vincula os parâmetros à instrução
    // 's' significa string, 'i' significa integer, 'd' significa double
    // O número de 's's deve corresponder ao número de '?'s
    $comando->bind_param("sssss", $nome, $formacao, $empresa, $bio_resumida, $email);

    // Executa o statement
    if ($comando->execute()) {
        echo "<h1 class='alert alert-success'>Cadastrado(a) com sucesso!</h1>";
    } else {
        echo "<h1 class='alert alert-danger'>Erro ao inserir o registro:</h1> "; 
    }

    // Fecha o statement e a conexão
    $comando->close();
    $conexao->close();
    ?>
</body>

</html>