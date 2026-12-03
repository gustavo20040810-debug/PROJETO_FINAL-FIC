<?php
// cursos/ver.php - página de detalhes de um curso (SELECT por ID)
require_once '../config/conexao.php';
require_once '../includes/funcoes.php';

$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT c.*, p.nome AS professor, p.titulo, p.especialidade, p.unidade,
        (SELECT COUNT(*) FROM alunos a WHERE a.curso_id = c.id AND a.status = 'ativo') AS ocupadas,
        (SELECT COUNT(*) FROM alunos a WHERE a.curso_id = c.id AND a.status = 'formado') AS formados
        FROM cursos c INNER JOIN professores p ON p.id = c.professor_id WHERE c.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$curso = $stmt->fetch();

if (!$curso) {
    definirMensagem('erro', 'Curso não encontrado.');
    redirecionar('listar.php');
}

// Últimos alunos matriculados no curso
$stmt = $pdo->prepare('SELECT nome, status FROM alunos WHERE curso_id = :id ORDER BY data_matricula DESC, id DESC LIMIT 5');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$recentes = $stmt->fetchAll();

$pct = min(100, round($curso['ocupadas'] / $curso['vagas'] * 100));
$lotado = $curso['ocupadas'] >= $curso['vagas'];

$base = '../'; $tituloPagina = $curso['nome']; $menu = 'cursos';
include '../includes/cabecalho.php';
?>
<p><a href="listar.php">« Voltar aos cursos</a></p>
<div class="detalhe">
    <img src="<?= e(imagemCurso($curso['imagem'], '../')) ?>" alt="<?= e($curso['nome']) ?>">
    <div class="infos">
        <span class="etiqueta"><?= e($curso['categoria']) ?></span>
        <h1><?= e($curso['nome']) ?></h1>
        <p><?= e($curso['descricao']) ?></p>
        <p>⏱ <strong>Carga horária:</strong> <?= (int)$curso['carga_horaria'] ?> horas</p>
        <p>💰 <strong>Investimento:</strong> <?= dinheiro($curso['preco']) ?></p>
        <p>👨‍🍳 <strong>Professor:</strong> <?= e($curso['professor']) ?> (<?= e($curso['titulo']) ?>) · <?= e($curso['unidade']) ?></p>
        <p>🎓 <strong>Formados:</strong> <?= (int)$curso['formados'] ?></p>

        <div class="barra-linha" style="grid-template-columns: 90px 1fr 60px">
            <span>Vagas</span>
            <div class="barra-fundo"><div class="barra <?= $lotado ? 'cheia' : '' ?>" style="width:<?= $pct ?>%"></div></div>
            <span class="valor"><?= (int)$curso['ocupadas'] ?>/<?= (int)$curso['vagas'] ?></span>
        </div>

        <p style="margin-top:14px">
            <?php if ($lotado): ?>
                <span class="selo selo-trancado">Turma lotada</span>
            <?php else: ?>
                <a class="botao" href="../alunos/cadastrar.php?curso=<?= (int)$curso['id'] ?>">Matricular-se</a>
            <?php endif; ?>
            <a class="botao botao-claro" href="editar.php?id=<?= (int)$curso['id'] ?>">Editar curso</a>
        </p>

        <h3 style="margin-top:20px">Últimas matrículas</h3>
        <?php if (!$recentes): ?><p>Nenhum aluno ainda.</p><?php endif; ?>
        <?php foreach ($recentes as $r): ?>
            <p>🧑‍🍳 <?= e($r['nome']) ?> <span class="selo selo-<?= e($r['status']) ?>"><?= e(STATUS_ALUNO[$r['status']]) ?></span></p>
        <?php endforeach; ?>
    </div>
</div>
<?php include '../includes/rodape.php'; ?>
