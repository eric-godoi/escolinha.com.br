<?php
require_once "conexao.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];
    $erroImagem = '';
    $imagem = salvarImagemUpload(
        isset($_FILES['imagem']) ? $_FILES['imagem'] : array('error' => UPLOAD_ERR_NO_FILE),
        $erroImagem
    );

    if ($imagem === false) {
        $mensagem = $erroImagem;
    } elseif (gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha, $imagem)) {
        $mensagem = "Aluno cadastrado com sucesso!";
    } else {
        if ($imagem !== null) {
            removerImagemUpload($imagem);
        }
        $mensagem = "Erro ao cadastrar aluno. Verifique os dados.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Aluno</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Cadastro de aluno</h1>
    <?php if (!empty($mensagem)): ?>
        <p><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        Nome: <input type="text" name="nome" required><br><br>
        CPF: <input type="text" name="cpf" required><br><br>
         Curso: <input type="text" name="curso" required><br><br>
        Login: <input type="text" name="login" required><br><br>
        Senha: <input type="password" name="senha" required><br><br>
        <div class="campo-imagem" data-upload-imagem>
            <span class="rotulo-imagem">Imagem</span>
            <div class="controle-imagem">
                <input id="imagem" class="input-imagem" type="file" name="imagem" accept="image/jpeg,image/png,image/gif,image/webp">
                <label class="botao-escolher-imagem" for="imagem">Escolher imagem</label>
                <span class="status-imagem" aria-live="polite">Nenhuma imagem escolhida</span>
                <img class="previa-imagem" alt="Prévia da imagem escolhida" hidden>
            </div>
        </div>
        <button type="submit">Gravar aluno</button>
    </form>
    <br>
    <a href="index.php">Voltar ao início</a>
    <script src="js/imagem-upload.js" defer></script>
</body>
</html>