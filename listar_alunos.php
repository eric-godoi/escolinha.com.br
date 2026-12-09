<?php
require_once "conexao.php";
require_once "functions.php";

$alunos = listar_alunos($conexao);
if ($alunos === false) {
    die("Não foi possível carregar a lista de alunos.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Alunos Cadastrados</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Alunos cadastrados</h1>
    <a href="gravar_aluno.php">Cadastrar novo aluno</a>
    <br><br>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF (MD5)</th>
            <th>Curso</th>
            <th>Login</th>
            <th>Imagem</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($alunos as $aluno) { ?>
        <tr>
            <td><?= (int) $aluno["id"] ?></td>
            <td><?= htmlspecialchars((string) $aluno["nome"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars((string) $aluno["cpf"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars((string) $aluno["curso"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars((string) $aluno["login"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <?php if (!empty($aluno["imagem"])): ?>
                    <img src="<?= htmlspecialchars($aluno["imagem"], ENT_QUOTES, "UTF-8") ?>" alt="Foto de <?= htmlspecialchars($aluno["nome"], ENT_QUOTES, "UTF-8") ?>" width="64" height="64" style="object-fit: cover;">
                <?php endif; ?>
            </td>
            <td>
                <a href="editar_aluno.php?id=<?= (int) $aluno["id"] ?>">Editar</a>
                <form action="excluir_aluno.php" method="POST" style="display:inline" onsubmit="return confirm('Deseja excluir este aluno?')">
                    <input type="hidden" name="id" value="<?= (int) $aluno["id"] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="index.php">Voltar ao início</a>
</body>
</html>