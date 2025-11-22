<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar dados do palestrante
        
    </title>
    <?php
include("conexao.php");

$id = $_GET['id'];

$sql = "SELECT * FROM palestrante WHERE id_palestrante = $id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Palestrante</title>
</head>
<body>

<h2>Editar Palestrante</h2>

<form action="update_action.php" method="POST">
    <input type="hidden" name="id" value="<?=$row['id_palestrante']; ?>">

    Nome: <input type="text" name="nome" value="<?= $row['nome'] ?>"><br><br>
    Formação: <input type="text" name="formacao" value="<?= $row['formacao'] ?>"><br><br>
    Empresa: <input type="text" name="empresa" value="<?= $row['empresa'] ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
    Bio: <textarea name="bio_resumida"><?= $row['bio_resumida'] ?></textarea><br><br>
    <button type="submit">Atualizar</button>
</form>

<?php
if ($_POST) {
    $nome = $_POST["nome"];
    $formacao = $_POST["formacao"];
    $empresa = $_POST["empresa"];
    $email = $_POST["email"];
    $bio = $_POST["bio_resumida"];

    $sql = "UPDATE palestrante SET 
                nome='$nome',
                formacao='$formacao',
                empresa='$empresa',
                email='$email',
                bio_resumida='$bio'
            WHERE id_palestrante = $id";

    if ($conn->query($sql)) {
        echo "Atualizado com sucesso!";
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

    $id = $_POST['id'];
    $descricao = $_POST ['descricao'];
    $data_entrega = $_POST ['data_entrega'];
    $prioridade = $_POST ['prioridade'];
    $responsavel = $_POST ['responsavel'];

    // O ID do registro que você quer buscar
    $id = $_POST["txtId"]; // Por exemplo, buscar o usuário com ID 5
    
    // Prepara a instrução SQL com um placeholder '?'
    $sql = "SELECT * FROM tarefa WHERE id = ?";

    // Prepara o statement
    $comando = $conexao->prepare($sql);

    // Vincula o parâmetro à instrução
    // 'i' significa integer, pois o ID é um número inteiro
    $comando->bind_param("i", $id);

    // Executa o statement
    $comando->execute();

    // Pega o resultado da consulta
    $resultado = $comando->get_result();

    // Verifica se encontrou o registro
    if ($resultado->num_rows > 0) {
        // Pega o registro (array associativo)
        $registro = $resultado->fetch_assoc();

        $descricao = $registro["descricao"];
        $data_entrega = $registro["data_entrega"];
        $prioridade = $registro["prioridade"];
        $responsavel = $registro["responsavel"];

    } else {
        echo "Nenhum registro encontrado com o ID fornecido.";
    }

    // Fecha o statement e a conexão
    $comando->close();
    $conexao->close();
    ?>


    <form method="post">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h2>Tarefa :: Editar</h2>
                    <div class="form-group">
                        <label>Id</label>
                        <input  type="text" class="form-control" required="" placeholder="Id da tarefa" name="txtId"
                            value="<?php echo $id ?>">
                    </div>

                    <div class="form-group">
                        <label>Descrição</label>
                        <input type="text" class="form-control" required="" placeholder="Descricao da tarefa"
                            name="txtDescricao" value="<?php echo $descricao ?>">
                    </div>

                    <div class="form-group">
                        <label>Data</label>
                        <input type="date" class="form-control" required="" name="txtData"
                            value="<?php echo $data_entrega ?>">
                    </div>

                    <div class="form-group">
                        <label>Prioridade</label>
                        <select name="txtPrioridade" class="form-control">
                            <option <?php if ($prioridade == 'Alta')
                                echo 'selected'; ?> value="Alta">Alta</option>
                            <option <?php if ($prioridade == 'Média')
                                echo 'selected'; ?> value="Média">Média</option>
                            <option <?php if ($prioridade == 'Baixa')
                                echo 'selected'; ?> value="Baixa">Baixa</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label>Responsável</label>
                        <input type="text" class="form-control" placeholder="Responsável pela tarefa"
                            name="txtResponsavel" value="<?php echo $responsavel ?>">
                    </div>


                    <br>
                    <div class="form-group">

                        <button type="submit" class="btn btn-primary" name="btEditar" formaction="tarefa_atualizar.php">
                            Editar
                        </button>

                        <button type="submit" class="btn btn-warning" name="btExcluir" formaction="tarefa_deletar.php">
                            Excluir
                        </button>


                        <a href="index.php">
                            <button type="button" class="btn btn-danger" name="btVoltar">
                                Voltar
                            </button>
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </form>

</body>

</html>