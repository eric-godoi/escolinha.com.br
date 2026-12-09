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
    } else {
        $erroImagem = '';
        $imagem = salvarImagemUpload(
            isset($_FILES['imagem']) ? $_FILES['imagem'] : array('error' => UPLOAD_ERR_NO_FILE),
            $erroImagem
        );

        if ($imagem === false) {
            $mensagem = $erroImagem;
        } elseif (gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha, $imagem)) {
            $mensagem = 'Professor cadastrado com sucesso!';
            $_POST = array();
        } else {
            if ($imagem !== null) {
                removerImagemUpload($imagem);
            }
            $mensagem = 'Erro ao cadastrar professor. Verifique se o login já está sendo usado.';
        }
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

        <form method="POST" action="gravar_professor.php" class="formulario" enctype="multipart/form-data">
            <input type="text" name="nome" maxlength="100" placeholder="Nome completo" required value="<?= htmlspecialchars(isset($_POST['nome']) ? $_POST['nome'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="cpf" maxlength="14" inputmode="numeric" placeholder="CPF" required value="<?= htmlspecialchars(isset($_POST['cpf']) ? $_POST['cpf'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="curso" maxlength="100" placeholder="Curso" required value="<?= htmlspecialchars(isset($_POST['curso']) ? $_POST['curso'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="text" name="login" maxlength="50" placeholder="Login" required value="<?= htmlspecialchars(isset($_POST['login']) ? $_POST['login'] : '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="password" name="senha" minlength="6" placeholder="Senha" required>
            <div class="campo-imagem" data-upload-imagem>
                <span class="rotulo-imagem">Imagem</span>
                <div class="controle-imagem">
                    <input id="imagem" class="input-imagem" type="file" name="imagem" accept="image/jpeg,image/png,image/gif,image/webp">
                    <label class="botao-escolher-imagem" for="imagem">Escolher imagem</label>
                    <span class="status-imagem" aria-live="polite">Nenhuma imagem escolhida</span>
                    <img class="previa-imagem" alt="Prévia da imagem escolhida" hidden>
                </div>
            </div>
            <button type="submit" class="botoes-index">Salvar</button>
        </form>

        <a href="listar_professores.php" class="botoes-index">Ver professores</a>
        <a href="index.php" class="botoes-index">Voltar ao Início</a>
    </div>
    <script src="js/imagem-upload.js" defer></script>
</body>
</html>
