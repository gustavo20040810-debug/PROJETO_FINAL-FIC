<?php
// dashboard.php - painel com números e gráficos (barras em CSS) vindos do MySQL
require_once 'config/conexao.php';
$base = ''; $tituloPagina = 'Dashboard'; $menu = 'dashboard';

// Cartões de totais
$t = $pdo->query("SELECT
    (SELECT COUNT(*) FROM alunos) AS total_alunos,
    (SELECT COUNT(*) FROM alunos WHERE status = 'ativo') AS ativos,
    (SELECT COUNT(*) FROM alunos WHERE status = 'formado') AS formados,
    (SELECT COUNT(*) FROM cursos) AS cursos,
    (SELECT COUNT(*) FROM professores) AS professores,
    (SELECT COALESCE(SUM(c.preco), 0) FROM alunos a INNER JOIN cursos c ON c.id = a.curso_id WHERE a.status <> 'trancado') AS receita")->fetch();

// Alunos por curso
$porCurso = $pdo->query("SELECT c.nome, COUNT(a.id) AS total FROM cursos c LEFT JOIN alunos a ON a.curso_id = c.id
    GROUP BY c.id, c.nome ORDER BY total DESC, c.nome")->fetchAll();

// Alunos por status
$porStatus = $pdo->query("SELECT status AS nome, COUNT(*) AS total FROM alunos GROUP BY status ORDER BY total DESC")->fetchAll();

// Cursos por categoria
$porCategoria = $pdo->query("SELECT categoria AS nome, COUNT(*) AS total FROM cursos GROUP BY categoria ORDER BY total DESC")->fetchAll();

// Ocupação das vagas (alunos ativos / vagas)
$ocupacao = $pdo->query("SELECT c.nome, c.vagas, COUNT(a.id) AS ocupadas FROM cursos c
    LEFT JOIN alunos a ON a.curso_id = c.id AND a.status = 'ativo'
    GROUP BY c.id, c.nome, c.vagas ORDER BY (COUNT(a.id) / c.vagas) DESC")->fetchAll();

// Matrículas por mês
$porMes = $pdo->query("SELECT DATE_FORMAT(data_matricula, '%m/%Y') AS nome, COUNT(*) AS total FROM alunos
    GROUP BY DATE_FORMAT(data_matricula, '%Y-%m'), DATE_FORMAT(data_matricula, '%m/%Y') ORDER BY DATE_FORMAT(data_matricula, '%Y-%m')")->fetchAll();

// Top cidades
$porCidade = $pdo->query("SELECT cidade AS nome, COUNT(*) AS total FROM alunos GROUP BY cidade ORDER BY total DESC, cidade LIMIT 6")->fetchAll();

// Professores com mais alunos
$porProf = $pdo->query("SELECT p.nome, COUNT(a.id) AS total FROM professores p
    LEFT JOIN cursos c ON c.professor_id = p.id LEFT JOIN alunos a ON a.curso_id = c.id
    GROUP BY p.id, p.nome ORDER BY total DESC")->fetchAll();

// Desenha uma lista de barras horizontais
function desenharBarras($linhas, $maximo = null)
{
    $maior = $maximo ?? max(1, max(array_map(function ($l) { return $l['total']; }, $linhas ?: [['total' => 1]])));
    foreach ($linhas as $l) {
        $pct = min(100, round($l['total'] / $maior * 100));
        echo '<div class="barra-linha"><span class="rotulo" title="' . e($l['nome']) . '">' . e(ucfirst($l['nome'])) . '</span>'
           . '<div class="barra-fundo"><div class="barra" style="width:' . $pct . '%"></div></div>'
           . '<span class="valor">' . (int)$l['total'] . '</span></div>';
    }
}

include 'includes/cabecalho.php';
?>
<h1>📊 Dashboard da FIC</h1>

<section class="numeros">
    <div class="numero"><strong><?= $t['total_alunos'] ?></strong><span>alunos cadastrados</span></div>
    <div class="numero"><strong><?= $t['ativos'] ?></strong><span>alunos ativos</span></div>
    <div class="numero"><strong><?= $t['formados'] ?></strong><span>formados</span></div>
    <div class="numero"><strong><?= $t['cursos'] ?></strong><span>cursos</span></div>
    <div class="numero"><strong><?= $t['professores'] ?></strong><span>professores</span></div>
    <div class="numero"><strong style="font-size:1.8rem"><?= dinheiro($t['receita']) ?></strong><span>receita (matrículas ativas e formadas)</span></div>
</section>

<div class="paineis">
    <section class="painel"><h3>🎓 Alunos por curso</h3><?php desenharBarras($porCurso); ?></section>

    <section class="painel"><h3>🔥 Ocupação das vagas (ativos / vagas)</h3>
        <?php foreach ($ocupacao as $o):
            $pct = min(100, round($o['ocupadas'] / $o['vagas'] * 100)); ?>
            <div class="barra-linha">
                <span class="rotulo" title="<?= e($o['nome']) ?>"><?= e($o['nome']) ?></span>
                <div class="barra-fundo"><div class="barra <?= $pct >= 100 ? 'cheia' : '' ?>" style="width:<?= $pct ?>%"></div></div>
                <span class="valor"><?= $o['ocupadas'] ?>/<?= $o['vagas'] ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="painel"><h3>🧑‍🍳 Alunos por status</h3><?php desenharBarras($porStatus); ?></section>
    <section class="painel"><h3>📚 Cursos por categoria</h3><?php desenharBarras($porCategoria); ?></section>
    <section class="painel"><h3>📅 Matrículas por mês</h3><?php desenharBarras($porMes); ?></section>
    <section class="painel"><h3>🌎 Cidades com mais alunos</h3><?php desenharBarras($porCidade); ?></section>
    <section class="painel"><h3>👨‍🍳 Alunos por professor</h3><?php desenharBarras($porProf); ?></section>
</div>
<?php include 'includes/rodape.php'; ?>
