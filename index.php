<?php
// index.php - página inicial
require_once 'config/conexao.php';
$base = ''; $tituloPagina = 'Início'; $menu = 'inicio';

$totais = $pdo->query("SELECT
    (SELECT COUNT(*) FROM alunos) AS alunos,
    (SELECT COUNT(*) FROM cursos) AS cursos,
    (SELECT COUNT(*) FROM professores) AS professores,
    (SELECT COUNT(*) FROM cortes) AS cortes")->fetch();

$destaques = $pdo->query("SELECT c.id, c.nome, c.descricao, c.categoria, c.carga_horaria, c.imagem, p.nome AS professor
    FROM cursos c INNER JOIN professores p ON p.id = c.professor_id ORDER BY c.preco DESC LIMIT 6")->fetchAll();

include 'includes/cabecalho.php';
?>
<section class="hero hero-foto">
    <p>🔥🥩🐂🐖🔥</p>
    <h1>Faculdade Interplanetária do Churrasco</h1>
    <p class="slogan"><strong>"Do pasto à brasa, de planeta em planeta."</strong></p>
    <p class="tema">Tema: a arte suprema do churrasco e do açougue. Aqui você aprende cortes, raças, temperos, fogo e maturação para se tornar um dos melhores mestres churrasqueiros do universo.</p>
    <a class="botao" href="cursos/listar.php">Ver cursos</a>
    <a class="botao botao-claro" href="alunos/cadastrar.php">Matricule-se</a>
</section>

<section class="numeros">
    <div class="numero"><strong><?= $totais['cursos'] ?></strong><span>cursos de elite</span></div>
    <div class="numero"><strong><?= $totais['alunos'] ?></strong><span>aprendizes de brasa</span></div>
    <div class="numero"><strong><?= $totais['professores'] ?></strong><span>mestres lendários</span></div>
    <div class="numero"><strong><?= $totais['cortes'] ?></strong><span>cortes estudados</span></div>
</section>

<h2>Cursos em destaque</h2>
<div class="grade">
    <?php foreach ($destaques as $c): ?>
        <a class="card card-foto" href="cursos/ver.php?id=<?= (int)$c['id'] ?>">
            <img src="<?= e(imagemCurso($c['imagem'])) ?>" alt="<?= e($c['nome']) ?>" loading="lazy">
            <div class="corpo">
                <span class="etiqueta"><?= e($c['categoria']) ?></span>
                <h3><?= e($c['nome']) ?></h3>
                <p><?= e($c['descricao']) ?></p>
                <p>⏱ <?= (int)$c['carga_horaria'] ?>h · 👨‍🍳 <?= e($c['professor']) ?></p>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<h2>Nossos diferenciais</h2>
<div class="grade">
    <div class="card"><div class="icone">🔥</div><h3>Fogo de verdade</h3><p>Aulas práticas em fogo de chão, grelha, smoker e parrilla.</p></div>
    <div class="card"><div class="icone">🐂</div><h3>Do boi ao prato</h3><p>Estudamos raças, anatomia e todos os cortes de bovinos, suínos, aves e ovinos.</p></div>
    <div class="card"><div class="icone">🧂</div><h3>Laboratório de temperos</h3><p>Sais, ervas, rubs e molhos criados por alquimistas de sabores.</p></div>
    <div class="card"><div class="icone">📊</div><h3>Dashboard acadêmico</h3><p>Acompanhe matrículas, vagas e desempenho dos cursos em tempo real.</p></div>
</div>

<h2>Explore o campus</h2>
<div class="grade">
    <a class="card" href="institucional.php"><h3>🏛 Institucional</h3><p>História, missão, valores, unidades e mestres.</p></a>
    <a class="card" href="enciclopedia.php"><h3>📖 Enciclopédia</h3><p>Raças, cortes e temperos.</p></a>
    <a class="card" href="cursos/listar.php"><h3>🎓 Cursos</h3><p>Gerencie o catálogo de cursos.</p></a>
    <a class="card" href="alunos/listar.php"><h3>🧑‍🍳 Alunos</h3><p>Gerencie matrículas.</p></a>
    <a class="card" href="dashboard.php"><h3>📊 Dashboard</h3><p>Gráficos de cursos, alunos e vagas.</p></a>
</div>
<?php include 'includes/rodape.php'; ?>
