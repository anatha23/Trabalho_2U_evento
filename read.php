<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Palestrantes</title>

   <?php
include("conexao_bd.php");

$sql = "SELECT * FROM palestrante ORDER BY nome ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Palestrantes</title>
</head>
<body>

<h2>Palestrantes Cadastrados</h2>

<a href="cadastro.php">+ Novo Palestrante</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Biografia</th>
        <th>Ações</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id_palestrante']; ?></td>
            <td><?= $row['nome']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['biografia']; ?></td>

            <td>
                <a href="update.php?id=<?= $row['id_palestrante']; ?>">Editar</a> |
                <a href="remove.php?id=<?= $row['id_palestrante']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>

</head>

<body>
    <form action="" method="post">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">


                <br>
                    <h2>Lista de Palestrantes</h2>

                    <br>

                    <div class="form-group">
                        <table>


                            <tr>
                                <th>Palestrantes de 'A' a 'Z'</th>
                            </tr>

                            <?php
                            // Prepara a instrução SQL com um placeholder '?'
                            $sql = "SELECT * FROM palestrante ORDER BY nome ASC";

                            // Prepara o statement
                            $comando = $conexao->prepare($sql);

                            // Executa o statement
                            $comando->execute();

                            // Pega o resultado da consulta
                            $resultado = $comando->get_result();

                            while($registro = $resultado->fetch_assoc())
                                {
                                   $nome = $registro["nome"];   
                            ?>

                            <tr>
                                <td><?php echo $nome ?></td>
                            </tr>
                            
                            <?php } ?>
                        

                        </table>
                    </div>

                    <br>

                    <div class="form-group">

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