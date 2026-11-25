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

function gravarRegistro($conexao, $tipo, $nome, $cpf, $curso, $login, $senha)
{
    $definicao = definirTabela($tipo);
    if ($definicao === false) {
        return false;
    }

    $cpfMd5 = md5($cpf);
    $senhaMd5 = md5($senha);
    $sql = 'INSERT INTO ' . $definicao['tabela']
        . ' (nome, cpf, curso, login, senha) VALUES (?, ?, ?, ?, ?)';
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        error_log('Falha ao preparar cadastro: ' . mysqli_error($conexao));
        return false;
    }

    if (!mysqli_stmt_bind_param($stmt, 'sssss', $nome, $cpfMd5, $curso, $login, $senhaMd5)) {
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

    $sql = 'SELECT ' . $definicao['id'] . ', nome, cpf, curso, login'
        . ' FROM ' . $definicao['tabela'] . ' ORDER BY nome';
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        error_log('Falha ao listar registros: ' . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conexao)));
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        return false;
    }

    mysqli_stmt_bind_result($stmt, $id, $nome, $cpf, $curso, $login);
    $registros = array();
    while (mysqli_stmt_fetch($stmt)) {
        $registros[] = array(
            'id' => $id,
            'nome' => $nome,
            'cpf' => $cpf,
            'curso' => $curso,
            'login' => $login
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

function gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha)
{
    return gravarRegistro($conexao, 'aluno', $nome, $cpf, $curso, $login, $senha);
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

function gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha)
{
    return gravarRegistro($conexao, 'professor', $nome, $cpf, $curso, $login, $senha);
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
