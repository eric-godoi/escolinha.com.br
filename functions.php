<?php

function definirTabela($tipo)
{
    if ($tipo === 'aluno') {
        return array('tabela' => 'alunos', 'id' => 'id_aluno');
    }

    if ($tipo === 'professor') {
        return array('tabela' => 'professores', 'id' => 'id_professor');
    }

    return false;
}

function salvarImagemUpload($arquivo, &$erro)
{
    $erro = '';
    if (!isset($arquivo['error'])) {
        $erro = 'Não foi possível receber a imagem.';
        return false;
    }

    if ($arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Falha no envio da imagem. Tente novamente.';
        return false;
    }

    if (!isset($arquivo['size'], $arquivo['tmp_name'])
        || !is_uploaded_file($arquivo['tmp_name'])
    ) {
        $erro = 'O arquivo enviado não pôde ser validado.';
        return false;
    }

    if ($arquivo['size'] < 1 || $arquivo['size'] > 5 * 1024 * 1024) {
        $erro = 'A imagem deve ter no máximo 5 MB.';
        return false;
    }

    $tiposPermitidos = array(
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    );
    $informacao = getimagesize($arquivo['tmp_name']);
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($informacao === false || $finfo === false) {
        if ($finfo !== false) {
            finfo_close($finfo);
        }
        $erro = 'O arquivo enviado não é uma imagem válida.';
        return false;
    }

    $mime = finfo_file($finfo, $arquivo['tmp_name']);
    finfo_close($finfo);
    if (!isset($tiposPermitidos[$mime]) || $informacao['mime'] !== $mime) {
        $erro = 'Envie uma imagem JPG, PNG, GIF ou WebP.';
        return false;
    }

    $diretorio = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($diretorio) && !mkdir($diretorio, 0755, true) && !is_dir($diretorio)) {
        error_log('Falha ao criar diretório para imagens: ' . $diretorio);
        $erro = 'Não foi possível salvar a imagem no servidor.';
        return false;
    }

    $nomeArquivo = bin2hex(random_bytes(16)) . '.' . $tiposPermitidos[$mime];
    $destino = $diretorio . DIRECTORY_SEPARATOR . $nomeArquivo;
    if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
        error_log('Falha ao mover imagem enviada para: ' . $destino);
        $erro = 'Não foi possível salvar a imagem no servidor.';
        return false;
    }

    return 'uploads/' . $nomeArquivo;
}

function removerImagemUpload($imagem)
{
    if (!preg_match('/^uploads\/[a-f0-9]{32}\.(jpg|png|gif|webp)$/', $imagem)) {
        return;
    }

    $caminho = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR
        . basename($imagem);
    if (is_file($caminho) && !unlink($caminho)) {
        error_log('Falha ao remover imagem órfã: ' . $caminho);
    }
}

function gravarRegistro($conexao, $tipo, $nome, $cpf, $curso, $login, $senha, $imagem = null)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $cpfMd5 = md5($cpf);
    $senhaMd5 = md5($senha);
    $sql = 'INSERT INTO ' . $definicao['tabela']
        . ' (nome, cpf, curso, login, senha, imagem) VALUES (?, ?, ?, ?, ?, ?)';
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        error_log('Falha ao preparar cadastro: ' . mysqli_error($conexao));
        return false;
    }

    if (!mysqli_stmt_bind_param($stmt, 'ssssss', $nome, $cpfMd5, $curso, $login, $senhaMd5, $imagem)) {
        error_log('Falha ao vincular cadastro: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    $sucesso = mysqli_stmt_execute($stmt);
    if (!$sucesso) {
        error_log('Falha ao gravar cadastro: ' . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
    return $sucesso;
}

function listarRegistros($conexao, $tipo)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $sql = 'SELECT ' . $definicao['id'] . ', nome, cpf, curso, login, imagem'
        . ' FROM ' . $definicao['tabela'] . ' ORDER BY nome';
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        error_log('Falha ao listar registros: ' . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conexao)));
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        return false;
    }

    mysqli_stmt_bind_result($stmt, $id, $nome, $cpf, $curso, $login, $imagem);
    $registros = array();
    while (mysqli_stmt_fetch($stmt)) {
        $registros[] = array(
            'id' => $id,
            'nome' => $nome,
            'cpf' => $cpf,
            'curso' => $curso,
            'login' => $login,
            'imagem' => $imagem
        );
    }

    if (mysqli_stmt_errno($stmt) !== 0) {
        error_log('Falha ao ler registros: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    mysqli_stmt_close($stmt);
    return $registros;
}

function buscarRegistro($conexao, $tipo, $id)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $sql = 'SELECT ' . $definicao['id'] . ', nome, cpf, curso, login FROM '
        . $definicao['tabela'] . ' WHERE ' . $definicao['id'] . ' = ? LIMIT 1';
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        error_log('Falha ao preparar consulta: ' . mysqli_error($conexao));
        return false;
    }

    if (!mysqli_stmt_bind_param($stmt, 'i', $id) || !mysqli_stmt_execute($stmt)) {
        error_log('Falha ao consultar registro: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    mysqli_stmt_bind_result($stmt, $idBanco, $nome, $cpf, $curso, $login);
    $encontrou = mysqli_stmt_fetch($stmt);

    if ($encontrou !== true) {
        if ($encontrou === false && mysqli_stmt_errno($stmt) !== 0) {
            error_log('Falha ao ler registro: ' . mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
        return false;
    }

    $registro = array(
        'id' => $idBanco,
        'nome' => $nome,
        'cpf' => $cpf,
        'curso' => $curso,
        'login' => $login
    );
    mysqli_stmt_close($stmt);
    return $registro;
}

function atualizarRegistro($conexao, $tipo, $id, $nome, $cpf, $curso, $login, $senha)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $cpfMd5 = $cpf === '' ? null : md5($cpf);
    if ($senha !== '') {
        $senhaMd5 = md5($senha);
        $sql = 'UPDATE ' . $definicao['tabela']
            . ' SET nome = ?, cpf = COALESCE(?, cpf), curso = ?, login = ?, senha = ?'
            . ' WHERE ' . $definicao['id'] . ' = ?';
        $stmt = mysqli_prepare($conexao, $sql);
        if (!$stmt) {
            error_log('Falha ao preparar atualização: ' . mysqli_error($conexao));
            return false;
        }
        $vinculou = mysqli_stmt_bind_param(
            $stmt,
            'sssssi',
            $nome,
            $cpfMd5,
            $curso,
            $login,
            $senhaMd5,
            $id
        );
    } else {
        $sql = 'UPDATE ' . $definicao['tabela']
            . ' SET nome = ?, cpf = COALESCE(?, cpf), curso = ?, login = ?'
            . ' WHERE ' . $definicao['id'] . ' = ?';
        $stmt = mysqli_prepare($conexao, $sql);
        if (!$stmt) {
            error_log('Falha ao preparar atualização: ' . mysqli_error($conexao));
            return false;
        }
        $vinculou = mysqli_stmt_bind_param($stmt, 'ssssi', $nome, $cpfMd5, $curso, $login, $id);
    }

    if (!$vinculou) {
        error_log('Falha ao vincular atualização: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    $sucesso = mysqli_stmt_execute($stmt);
    if (!$sucesso) {
        error_log('Falha ao atualizar registro: ' . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
    return $sucesso;
}

function excluirRegistro($conexao, $tipo, $id)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $sql = 'DELETE FROM ' . $definicao['tabela'] . ' WHERE ' . $definicao['id'] . ' = ?';
    $stmt = mysqli_prepare($conexao, $sql);
    if (!$stmt) {
        error_log('Falha ao preparar exclusão: ' . mysqli_error($conexao));
        return false;
    }

    if (!mysqli_stmt_bind_param($stmt, 'i', $id) || !mysqli_stmt_execute($stmt)) {
        error_log('Falha ao excluir registro: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    $excluiu = mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);
    return $excluiu;
}

function contarRegistros($conexao, $tipo)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $sql = 'SELECT COUNT(*) FROM ' . $definicao['tabela'];
    $stmt = mysqli_prepare($conexao, $sql);
    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        error_log('Falha ao contar registros: ' . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conexao)));
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        return false;
    }

    mysqli_stmt_bind_result($stmt, $total);
    $resultado = mysqli_stmt_fetch($stmt);
    if ($resultado !== true) {
        error_log('Falha ao ler total de registros: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    mysqli_stmt_close($stmt);
    return (int) $total;
}

function pesquisarRegistros($conexao, $tipo, $termo)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $sql = 'SELECT ' . $definicao['id'] . ', nome, cpf, curso, login FROM ' . $definicao['tabela']
        . ' WHERE nome LIKE ? OR curso LIKE ? OR login LIKE ? ORDER BY nome';
    $stmt = mysqli_prepare($conexao, $sql);
    if (!$stmt) {
        error_log('Falha ao preparar pesquisa: ' . mysqli_error($conexao));
        return false;
    }

    $busca = '%' . $termo . '%';
    if (!mysqli_stmt_bind_param($stmt, 'sss', $busca, $busca, $busca)
        || !mysqli_stmt_execute($stmt)
    ) {
        error_log('Falha ao pesquisar registros: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    mysqli_stmt_bind_result($stmt, $id, $nome, $cpf, $curso, $login);
    $alunos = array();
    while (mysqli_stmt_fetch($stmt)) {
        $alunos[] = array(
            'id' => $id,
            'nome' => $nome,
            'cpf' => $cpf,
            'curso' => $curso,
            'login' => $login
        );
    }

    if (mysqli_stmt_errno($stmt) !== 0) {
        error_log('Falha ao ler resultados da pesquisa: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    mysqli_stmt_close($stmt);
    return $alunos;
}

function pesquisar_alunos($conexao, $termo)
{
    return pesquisarRegistros($conexao, 'aluno', $termo);
}

function pesquisar_professores($conexao, $termo)
{
    return pesquisarRegistros($conexao, 'professor', $termo);
}

function gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha, $imagem = null)
{
    return gravarRegistro($conexao, 'aluno', $nome, $cpf, $curso, $login, $senha, $imagem);
}

function listar_alunos($conexao)
{
    return listarRegistros($conexao, 'aluno');
}

function buscar_aluno($conexao, $id_aluno)
{
    return buscarRegistro($conexao, 'aluno', $id_aluno);
}

function atualizar_aluno($conexao, $id_aluno, $nome, $cpf, $curso, $login, $senha)
{
    return atualizarRegistro($conexao, 'aluno', $id_aluno, $nome, $cpf, $curso, $login, $senha);
}

function excluir_aluno($conexao, $id_aluno)
{
    return excluirRegistro($conexao, 'aluno', $id_aluno);
}

function gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha, $imagem = null)
{
    return gravarRegistro($conexao, 'professor', $nome, $cpf, $curso, $login, $senha, $imagem);
}

function listar_professores($conexao)
{
    return listarRegistros($conexao, 'professor');
}

function buscar_professor($conexao, $id_professor)
{
    return buscarRegistro($conexao, 'professor', $id_professor);
}

function atualizar_professor($conexao, $id_professor, $nome, $cpf, $curso, $login, $senha)
{
    return atualizarRegistro($conexao, 'professor', $id_professor, $nome, $cpf, $curso, $login, $senha);
}

function excluir_professor($conexao, $id_professor)
{
    return excluirRegistro($conexao, 'professor', $id_professor);
}
