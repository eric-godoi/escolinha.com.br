<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(isset($_POST['nome']) ? $_POST['nome'] : '');
    $cpf = preg_replace('/\D+/', '', trim(isset($_POST['cpf']) ? $_POST['cpf'] : ''));
    $curso = trim(isset($_POST['curso']) ? $_POST['curso'] : '');
    $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if ($nome === '' || $curso === '' || $login === '' || strlen($cpf) !== 11 || strlen($senha) < 6) {
        $mensagem = 'Preencha todos os campos. O CPF deve ter 11 dígitos e a senha pelo menos 6 caracteres.';
    } elseif (strlen($nome) > 100 || strlen($curso) > 100 || strlen($login) > 50) {
        $mensagem = 'Nome, curso ou login excede o limite permitido.';
    } elseif (gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha)) {
        $mensagem = 'Professor cadastrado com sucesso!';
        $_POST = array();
    } else {
        $mensagem = 'Erro ao cadastrar professor. Verifique se o login já está sendo usado.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gravar Professor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="pagina-interna">
        <h1 class="titulo-pagina">Cadastrar Professor</h1>
        <?php if ($mensagem !== ''): ?>
            <p class="alerta"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="gravar_professor.php" class="formulario">
            <input type="text" name="nome" maxlength="100" placeholder="Nome completo" required value="<?= htmlspecialchars(isset($_POST['nome']) ? $_POST['nome'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="cpf" maxlength="14" inputmode="numeric" placeholder="CPF" required value="<?= htmlspecialchars(isset($_POST['cpf']) ? $_POST['cpf'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="curso" maxlength="100" placeholder="Curso" required value="<?= htmlspecialchars(isset($_POST['curso']) ? $_POST['curso'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="login" maxlength="50" placeholder="Login" required value="<?= htmlspecialchars(isset($_POST['login']) ? $_POST['login'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="password" name="senha" minlength="6" placeholder="Senha" required>
            <button type="submit" class="botoes-index">Salvar</button>
        </form>

        <a href="listar_professores.php" class="botoes-index">Ver professores</a>
        <a href="index.php" class="botoes-index">Voltar ao Início</a>
    </div>
</body>
</html>
