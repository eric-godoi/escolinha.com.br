<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}

$id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit('Identificador de professor inválido.');
}

if (!excluir_professor($conexao, $id)) {
    http_response_code(500);
    exit('Não foi possível excluir o professor.');
}

header('Location: listar_professores.php');
exit;
?>
