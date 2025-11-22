<?php
include("conexao_bd.php");

$nome = $_POST['nome'];
$bio = $_POST['biografia'];
$email = $_POST['email'];

$sql = "INSERT INTO palestrante (nome, biografia, email)
        VALUES ('$nome', '$bio', '$email')";

if (mysqli_query($conn, $sql)) {
    echo "Palestrante cadastrado com sucesso!<br>";
    echo "<a href='read.php'>Voltar</a>";
} else {
    echo "Erro: " . mysqli_error($conn);
}
?>