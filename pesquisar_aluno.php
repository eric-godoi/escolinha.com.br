<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$termo = trim(isset($_GET['termo']) ? $_GET['termo'] : '');
$alunos = null;
$erro = '';
$totalAlunos = contarRegistros($conexao, 'aluno');

if ($totalAlunos === false) {
    $erro = 'Não foi possível verificar os alunos cadastrados.';
} elseif ($termo !== '') {
    if (strlen($termo) > 100) {
        $erro = 'Digite no máximo 100 caracteres para pesquisar.';
    } else {
        $alunos = pesquisar_alunos($conexao, $termo);
        if ($alunos === false) {
            $erro = 'Não foi possível realizar a pesquisa. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesquisar alunos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="pagina-interna">
        <h1 class="titulo-pagina">Pesquisar alunos</h1>
        <form method="get" action="pesquisar_aluno.php" class="formulario">
            <label for="termo">Pesquise por nome, curso ou login</label>
            <input id="termo" type="search" name="termo" maxlength="100" value="<?= htmlspecialchars($termo, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="botoes-index">Pesquisar</button>
        </form>

        <?php if ($erro !== ''): ?>
            <p class="alerta"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php elseif ($termo !== '' && is_array($alunos) && count($alunos) === 0): ?>
            <p>Nenhum aluno encontrado para essa pesquisa.</p>
        <?php elseif ($termo === '' && $totalAlunos === 0): ?>
            <p>Ainda não há alunos cadastrados. Cadastre um aluno para começar.</p>
        <?php elseif (is_array($alunos) && count($alunos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF (MD5)</th>
                        <th>Curso</th>
                        <th>Login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?= (int) $aluno['id'] ?></td>
                            <td><?= htmlspecialchars((string) $aluno['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $aluno['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $aluno['curso'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $aluno['login'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="gravar_aluno.php">Cadastrar aluno</a></p>
        <p><a href="listar_alunos.php">Voltar à lista</a> | <a href="index.php">Início</a></p>
    </main>
</body>
</html>
