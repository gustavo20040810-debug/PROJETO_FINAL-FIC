<?php
// alunos/cadastrar.php - INSERT
require_once '../config/conexao.php';
require_once '../includes/funcoes.php';

$aluno = ['nome' => '', 'email' => '', 'data_nascimento' => '', 'cidade' => '', 'curso_id' => ctype_digit($_GET['curso'] ?? '') ? $_GET['curso'] : '', 'status' => 'ativo'];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aluno = lerDadosAluno($_POST);            // 1) lê o formulário
    $erros = validarAluno($aluno, $pdo);       // 2) valida

    if (!$erros) {                             // 3) só grava se não houver erros
        $sql = 'INSERT INTO alunos (nome, email, data_nascimento, cidade, status, data_matricula, curso_id)
                VALUES (:nome, :email, :nasc, :cidade, :status, :matricula, :curso)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $aluno['nome']);
        $stmt->bindValue(':email', $aluno['email']);
        $stmt->bindValue(':nasc', $aluno['data_nascimento']);
        $stmt->bindValue(':cidade', $aluno['cidade']);
        $stmt->bindValue(':status', $aluno['status']);
        $stmt->bindValue(':matricula', date('Y-m-d'));
        $stmt->bindValue(':curso', (int)$aluno['curso_id'], PDO::PARAM_INT);
        $stmt->execute();

        definirMensagem('sucesso', 'Aluno matriculado com sucesso!');
        redirecionar('listar.php');
    }
}

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();
$base = '../'; $tituloPagina = 'Nova matrícula'; $menu = 'alunos'; $tituloAcao = '🔥 Nova matrícula';
include '../includes/cabecalho.php';
include 'form.php';
include '../includes/rodape.php';
