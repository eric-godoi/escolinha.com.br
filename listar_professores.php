<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$professores = listar_professores($conexao);
if ($professores === false) {
    die('Não foi possível carregar a lista de professores.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Professores</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Professores cadastrados</h1>
    <a href="gravar_professor.php">Cadastrar novo professor</a>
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
        <?php foreach ($professores as $prof): ?>
        <tr>
            <td><?= (int) $prof['id'] ?></td>
            <td><?= htmlspecialchars((string) $prof['nome'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $prof['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $prof['curso'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $prof['login'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <?php if (!empty($prof['imagem'])): ?>
                    <img src="<?= htmlspecialchars($prof['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de <?= htmlspecialchars($prof['nome'], ENT_QUOTES, 'UTF-8') ?>" width="64" height="64" style="object-fit: cover;">
                <?php endif; ?>
            </td>
            <td>
                <a href="editar_professor.php?id=<?= (int) $prof['id'] ?>">Editar</a>
                <form action="excluir_professor.php" method="POST" style="display:inline" onsubmit="return confirm('Deseja realmente excluir este professor?')">
                    <input type="hidden" name="id" value="<?= (int) $prof['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="index.php">Voltar ao início</a>
</body>
</html>
