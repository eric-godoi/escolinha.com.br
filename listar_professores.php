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
    <div class="pagina-interna">
        <h1 class="titulo-pagina">Lista de Professores</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF (MD5)</th>
                    <th>Curso</th>
                    <th>Login</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($professores as $prof): ?>
                <tr>
                    <td><?= (int) $prof['id'] ?></td>
                    <td><?= htmlspecialchars((string) $prof['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $prof['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $prof['curso'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $prof['login'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form action="excluir_professor.php" method="POST" onsubmit="return confirm('Deseja realmente excluir este professor?');">
                            <input type="hidden" name="id" value="<?= (int) $prof['id'] ?>">
                            <a href="editar_professor.php?id=<?= (int) $prof['id'] ?>">Editar</a>
                            <button type="submit" class="btn-excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.php" class="botoes-index">Voltar ao Início</a>
    </div>
</body>
</html>
