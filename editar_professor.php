<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$id_professor = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if ($id_professor === false || $id_professor === null || $id_professor < 1) {
    http_response_code(400);
    exit('Identificador de professor inválido.');
}

$professor = buscar_professor($conexao, $id_professor);
if ($professor === false) {
    http_response_code(404);
    exit('Professor não encontrado.');
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(isset($_POST['nome']) ? $_POST['nome'] : '');
    $cpf = preg_replace('/\D+/', '', trim(isset($_POST['cpf']) ? $_POST['cpf'] : ''));
    $curso = trim(isset($_POST['curso']) ? $_POST['curso'] : '');
    $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if ($nome === '' || $curso === '' || $login === '') {
        $mensagem = 'Preencha nome, curso e login.';
    } elseif ($cpf !== '' && strlen($cpf) !== 11) {
        $mensagem = 'Se quiser alterar o CPF, informe os 11 dígitos.';
    } elseif ($senha !== '' && strlen($senha) < 6) {
        $mensagem = 'A nova senha deve ter pelo menos 6 caracteres.';
    } elseif (atualizar_professor($conexao, $id_professor, $nome, $cpf, $curso, $login, $senha)) {
        header('Location: listar_professores.php');
        exit;
    } else {
        $mensagem = 'Não foi possível atualizar o professor.';
    }

    $professor['nome'] = $nome;
    $professor['curso'] = $curso;
    $professor['login'] = $login;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Professor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="pagina-interna">
        <h1 class="titulo-pagina">Editar professor</h1>
        <?php if ($mensagem !== ''): ?>
            <p class="alerta"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="POST" class="formulario">
            <input name="nome" maxlength="100" value="<?= htmlspecialchars($professor['nome'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="cpf">CPF</label>
            <input id="cpf" name="cpf" maxlength="14" inputmode="numeric" placeholder="Deixe vazio para manter o CPF atual">
            <small>O CPF salvo está em MD5 e não pode ser recuperado para preencher este campo.</small>
            <input name="curso" maxlength="100" value="<?= htmlspecialchars($professor['curso'], ENT_QUOTES, 'UTF-8') ?>" required>
            <input name="login" maxlength="50" value="<?= htmlspecialchars($professor['login'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="senha">Nova senha</label>
            <input id="senha" type="password" name="senha" minlength="6" placeholder="Deixe vazio para manter a senha atual">
            <button type="submit" class="botoes-index">Salvar alterações</button>
        </form>
        <a href="listar_professores.php" class="botoes-index">Cancelar e voltar</a>
    </main>
</body>
</html>
