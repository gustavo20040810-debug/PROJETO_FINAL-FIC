<?php
// alunos/excluir.php - pede confirmação (GET) e executa o DELETE (POST)
require_once '../config/conexao.php';
require_once '../includes/funcoes.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, nome, email FROM alunos WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$aluno = $stmt->fetch();

if (!$aluno) {
    definirMensagem('erro', 'Aluno não encontrado.');
    redirecionar('listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM alunos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    definirMensagem('sucesso', 'Aluno excluído com sucesso.');
    redirecionar('listar.php');
}

$base = '../'; $tituloPagina = 'Excluir aluno'; $menu = 'alunos';
include '../includes/cabecalho.php';
?>
<h1>🗑 Excluir aluno</h1>
<form class="formulario" method="post">
    <p>Tem certeza que deseja excluir <strong><?= e($aluno['nome']) ?></strong> (<?= e($aluno['email']) ?>)?</p>
    <p>Esta ação não pode ser desfeita.</p><br>
    <input type="hidden" name="id" value="<?= $aluno['id'] ?>">
    <button class="botao botao-perigo" type="submit">Sim, excluir</button>
    <a class="botao botao-claro" href="listar.php">Cancelar</a>
</form>
<?php include '../includes/rodape.php'; ?>
