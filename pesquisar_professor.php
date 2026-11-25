<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$termo = trim(isset($_GET['termo']) ? $_GET['termo'] : '');
$professores = null;
$erro = '';
$totalProfessores = contarRegistros($conexao, 'professor');

if ($totalProfessores === false) {
    $erro = 'Não foi possível verificar os professores cadastrados.';
} elseif ($termo !== '') {
    if (strlen($termo) > 100) {
        $erro = 'Digite no máximo 100 caracteres para pesquisar.';
    } else {
        $professores = pesquisar_professores($conexao, $termo);
        if ($professores === false) {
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
    <title>Pesquisar professores</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="pagina-interna">
        <h1 class="titulo-pagina">Pesquisar professores</h1>
        <form method="get" action="pesquisar_professor.php" class="formulario">
            <label for="termo">Pesquise por nome, curso ou login</label>
            <input id="termo" type="search" name="termo" maxlength="100" value="<?= htmlspecialchars($termo, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="botoes-index">Pesquisar</button>
        </form>

        <?php if ($erro !== ''): ?>
            <p class="alerta"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php elseif ($termo !== '' && is_array($professores) && count($professores) === 0): ?>
            <p>Nenhum professor encontrado para essa pesquisa.</p>
        <?php elseif ($termo === '' && $totalProfessores === 0): ?>
            <p>Ainda não há professores cadastrados. Cadastre um professor para começar.</p>
        <?php elseif (is_array($professores) && count($professores) > 0): ?>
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
                    <?php foreach ($professores as $professor): ?>
                        <tr>
                            <td><?= (int) $professor['id'] ?></td>
                            <td><?= htmlspecialchars((string) $professor['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $professor['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $professor['curso'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $professor['login'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="gravar_professor.php">Cadastrar professor</a></p>
        <p><a href="listar_professores.php">Voltar à lista</a> | <a href="index.php">Início</a></p>
    </main>
</body>
</html>
