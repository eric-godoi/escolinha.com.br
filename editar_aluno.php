<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$id_aluno = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if ($id_aluno === false || $id_aluno === null || $id_aluno < 1) {
    http_response_code(400);
    exit('Identificador de aluno inválido.');
}

$aluno = buscar_aluno($conexao, $id_aluno);
if ($aluno === false) {
    http_response_code(404);
    exit('Aluno não encontrado.');
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(isset($_POST['nome']) ? $_POST['nome'] : '');
    $cpf = trim(isset($_POST['cpf']) ? $_POST['cpf'] : '');
    $curso = trim(isset($_POST['curso']) ? $_POST['curso'] : '');
    $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    $cpfNumerico = preg_replace('/\D+/', '', $cpf);

    if ($nome === '' || $curso === '' || $login === '') {
        $mensagem = 'Preencha nome, curso e login.';
    } elseif ($cpfNumerico !== '' && strlen($cpfNumerico) !== 11) {
        $mensagem = 'Se quiser alterar o CPF, informe os 11 dígitos.';
    } elseif ($senha !== '' && strlen($senha) < 6) {
        $mensagem = 'A nova senha deve ter pelo menos 6 caracteres.';
    } elseif (atualizar_aluno($conexao, $id_aluno, $nome, $cpfNumerico, $curso, $login, $senha)) {
        header('Location: listar_alunos.php');
        exit;
    } else {
        $mensagem = 'Não foi possível atualizar o aluno.';
    }

    $aluno['nome'] = $nome;
    $aluno['curso'] = $curso;
    $aluno['login'] = $login;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar aluno</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="pagina-interna">
        <h1 class="titulo-pagina">Editar aluno</h1>
        <?php if ($mensagem !== ''): ?>
            <p class="alerta"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="POST" class="formulario">
            <input type="text" name="nome" maxlength="100" placeholder="Nome completo" value="<?= htmlspecialchars($aluno['nome'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="cpf">CPF</label>
            <input id="cpf" type="text" name="cpf" maxlength="14" inputmode="numeric" placeholder="Deixe vazio para manter o CPF atual">
            <small>O CPF salvo está em MD5 e não pode ser recuperado para preencher este campo.</small>
            <input type="text" name="curso" maxlength="100" placeholder="Curso" value="<?= htmlspecialchars($aluno['curso'], ENT_QUOTES, 'UTF-8') ?>" required>
            <input type="text" name="login" maxlength="50" placeholder="Login" value="<?= htmlspecialchars($aluno['login'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="senha">Nova senha</label>
            <input id="senha" type="password" name="senha" minlength="6" placeholder="Deixe vazio para manter a senha atual">
            <button type="submit" class="botoes-index">Salvar alterações</button>
        </form>
        <a href="listar_alunos.php" class="botoes-index">Voltar à lista</a>
    </main>
</body>
</html>
