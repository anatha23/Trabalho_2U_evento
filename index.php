<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Sul da Bahia
    2025</title>
    <?php
    include "conexao.php";
    $sql = "SELECT * FROM palestrante ORDER BY nome ASC";
    $result = $sconn->query($sql);
    ?>

    <h2>Lista de Palestrantes</h2>
    <a href="criar.php">Cadastrar
      NOVO</a>
      <br><br>

      <table border="1" cellpadding="10">
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Formação</th>
          <th>Empresa</th>
          <th>Bio_resumida</th>
          <th>Email</th>
</tr>
</head>
<body>
      <main class="bg-light">
          <div class="item bg-gradient">
            <a href="register.php">Inscrição do participante</a>
          </div>
          <div class="item bg-gradient">
            <a href="cadastro.php">Cadastrar palestrante</a>
          </div>
          <div class="item bg-gradient">
            <a href="read.php">Listar palestrantes</a>
          </div>
          <div class="item bg-gradient">
            <a href="update.php">Editar dados do palestrante</a>
          </div>
          <div class="item bg-gradient">
            <a href="remove.php">Remover um palestrante</a>
          </div>
</body>
</html>