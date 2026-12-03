<?php
// alunos/editar.php - SELECT (preenche o formulário) + UPDATE
require_once '../config/conexao.php';
require_once '../includes/funcoes.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

// Busca o registro pelo ID
$stmt = $pdo->prepare('SELECT nome, email, data_nascimento, cidade, curso_id, status FROM alunos WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$aluno = $stmt->fetch();

if (!$aluno) {
    definirMensagem('erro', 'Aluno não encontrado.');
    redirecionar('listar.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aluno = lerDadosAluno($_POST);
    $erros = validarAluno($aluno, $pdo, $id);   // passa o $id para ignorar o próprio registro

    if (!$erros) {
        $sql = 'UPDATE alunos SET nome = :nome, email = :email, data_nascimento = :nasc,
                cidade = :cidade, status = :status, curso_id = :curso WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $aluno['nome']);
        $stmt->bindValue(':email', $aluno['email']);
        $stmt->bindValue(':nasc', $aluno['data_nascimento']);
        $stmt->bindValue(':cidade', $aluno['cidade']);
        $stmt->bindValue(':status', $aluno['status']);
        $stmt->bindValue(':curso', (int)$aluno['curso_id'], PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        definirMensagem('sucesso', 'Aluno atualizado com sucesso!');
        redirecionar('listar.php');
    }
}

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();
$base = '../'; $tituloPagina = 'Editar aluno'; $menu = 'alunos'; $tituloAcao = '✏️ Editar aluno';
include '../includes/cabecalho.php';
include 'form.php';
include '../includes/rodape.php';
