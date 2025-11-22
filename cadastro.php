<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar palestrante</title>
    <?php
    include "referencias.php";
    ?>
</head>

<body>
    <form method="post" action="create.php">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <br>
                <h2>Cadastrar palestrante</h2>
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" class="form-control" placeholder="Nome do palestrante" name="txtNome">
                </div>
                <div class="form-group">
                    <label>Formação</label>
                    <input type="text" class="form-control" placeholder="Formação do palestrante" name="txtFormacao">
                </div>
                <div class="form-group">
                    <label>Empresa</label>
                    <input type="text" class="form-control" placeholder="Empresa do palestrante" name="txtEmpresa">
                </div>
                <div class="form-group">
                    <label>Biografia resumida</label>
                    <input type="text" class="form-control" placeholder="Biografia do palestrante" name="txtBiografia">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" class="form-control" placeholder="Email do palestrante" name="txtEmail">
                </div>


                <br>
                <div class="form-group">

                    <button class="btn btn-primary" type="submit">Cadastrar</button>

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