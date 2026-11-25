<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

$total_alunos = contarRegistros($conexao, 'aluno');
$total_professores = contarRegistros($conexao, 'professor');
if ($total_alunos === false || $total_professores === false) {
    die('Não foi possível carregar os totais do sistema.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema Escolar</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="grid-container index">
        <h1 class="titulo">Sistema Escolar</h1>
            <div class="inicio">
                <div class="alunos">
                    <h2>Alunos (<?= $total_alunos ?>)</h2>
                    <div class="botoes">
                        <div class="botao-gravar">
                            <a class="botoes-index" href="gravar_aluno.php">Gravar aluno</a>
                        </div>
                        <div class="botao-listar">
                            <a class="botoes-index" href="listar_alunos.php">Listar alunos</a>
                        </div>
                        <div class="botao-pesquisar">
                            <a class="botoes-index" href="pesquisar_aluno.php">Pesquisar aluno</a>
                        </div>
                    </div>
                </div>
               
                <div class="professores">
                    <h2>Professores (<?= $total_professores ?>)</h2>
                    <div class="botoes">
                        <div class="botao-gravar">
                            <a class="botoes-index" href="gravar_professor.php">Gravar professor</a> 
                        </div>
                        <div class="botao-listar">
                            <a class="botoes-index" href="listar_professores.php">Listar professores</a>
                        </div>
                        <div class="botao-pesquisar">
                            <a class="botoes-index" href="pesquisar_professor.php">Pesquisar professor</a>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    
</body>
</html>
    