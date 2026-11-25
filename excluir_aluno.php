<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}

$id_aluno = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
if ($id_aluno === false || $id_aluno === null || $id_aluno < 1) {
    http_response_code(400);
    exit('Identificador de aluno inválido.');
}

if (!excluir_aluno($conexao, $id_aluno)) {
    http_response_code(500);
    exit('Não foi possível excluir o aluno.');
}

header('Location: listar_alunos.php');
exit;
