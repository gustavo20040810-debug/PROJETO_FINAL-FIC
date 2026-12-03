<?php
// institucional.php - informações sobre a universidade
require_once 'config/conexao.php';
$base = ''; $tituloPagina = 'Institucional'; $menu = 'inst';
$professores = $pdo->query('SELECT nome, titulo, especialidade, unidade FROM professores ORDER BY nome')->fetchAll();
include 'includes/cabecalho.php';
?>
<h1>🏛 Institucional</h1>

<h2>Nossa história</h2>
<p>Em 2077, durante uma viagem espacial, o Grão-Mestre Zé do Fogo percebeu que nenhuma estação orbital tinha um bom churrasco. Pousou em Marte com um saco de carvão, uma picanha e muita fé, e acendeu a primeira brasa interplanetária. O cheiro atraiu mestres de todos os cantos da galáxia, e assim nasceu a FIC.</p>

<div class="grade">
    <div class="card"><div class="icone">🎯</div><h3>Missão</h3><p>Formar os melhores churrasqueiros e açougueiros do universo, com técnica, respeito ao animal e amor pela brasa.</p></div>
    <div class="card"><div class="icone">🔭</div><h3>Visão</h3><p>Ser referência galáctica em ensino de carnes, fogo e sabor até 2100.</p></div>
    <div class="card"><div class="icone">💎</div><h3>Valores</h3><p>Respeito à carne, paciência com o fogo, higiene rigorosa, e nunca furar a fila do espeto.</p></div>
</div>

<h2>Estrutura e unidades</h2>
<div class="grade">
    <div class="card"><h3>🌍 Campus Terra</h3><p>Sede principal. Fogo de chão e câmara de maturação.</p></div>
    <div class="card"><h3>🔴 Campus Marte</h3><p>Laboratório de temperos e churrasqueiras de ferro.</p></div>
    <div class="card"><h3>🪐 Campus Saturno</h3><p>Ateliê de facas e centro de maturação.</p></div>
    <div class="card"><h3>🌌 Campus Júpiter</h3><p>Escola de gestão e rodízio.</p></div>
    <div class="card"><h3>🌾 Campus Pampa</h3><p>Churrasco gaúcho raiz, com fogo de chão.</p></div>
</div>

<h2>Galeria da FIC</h2>
<div class="galeria">
    <?php foreach (IMAGENS as $arquivo => $descricao): ?>
        <figure>
            <img src="assets/img/<?= e($arquivo) ?>" alt="<?= e($descricao) ?>" loading="lazy">
            <figcaption><?= e($descricao) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>

<h2>Corpo docente</h2>
<div class="grade">
    <?php foreach ($professores as $p): ?>
        <div class="card">
            <span class="etiqueta"><?= e($p['unidade']) ?></span>
            <h3><?= e($p['nome']) ?></h3>
            <p><strong><?= e($p['titulo']) ?></strong><br><?= e($p['especialidade']) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2>Curiosidades</h2>
<div class="card">
    <p>🥩 A formatura é feita ao redor de uma fogueira, e o diploma só é entregue depois de o formando fatiar uma picanha sem errar a fibra.</p>
    <p>🔥 O mascote da FIC é o Boi Astronauta, que usa capacete de grelha.</p>
    <p>🧂 O lema não oficial: "Sal só na hora, brasa só com paciência."</p>
</div>
<?php include 'includes/rodape.php'; ?>
