<?php
// enciclopedia.php - raças, cortes e temperos (consulta com filtro por animal)
require_once 'config/conexao.php';
$base = ''; $tituloPagina = 'Enciclopédia'; $menu = 'enciclo';

$animais = ['Bovino', 'Suíno', 'Ovino', 'Caprino', 'Ave'];
$animal = $_GET['animal'] ?? '';
if (!in_array($animal, $animais, true)) { $animal = ''; }

$sqlRacas = 'SELECT * FROM racas' . ($animal ? ' WHERE animal = :animal' : '') . ' ORDER BY animal, nome';
$stmt = $pdo->prepare($sqlRacas);
if ($animal) { $stmt->bindValue(':animal', $animal); }
$stmt->execute();
$racas = $stmt->fetchAll();

$sqlCortes = 'SELECT * FROM cortes' . ($animal ? ' WHERE animal = :animal' : '') . ' ORDER BY animal, nome';
$stmt = $pdo->prepare($sqlCortes);
if ($animal) { $stmt->bindValue(':animal', $animal); }
$stmt->execute();
$cortes = $stmt->fetchAll();

$temperos = $pdo->query('SELECT * FROM temperos ORDER BY tipo, nome')->fetchAll();
$icone = ['Bovino' => '🐂', 'Suíno' => '🐖', 'Ovino' => '🐑', 'Caprino' => '🐐', 'Ave' => '🐔'];
include 'includes/cabecalho.php';
?>
<h1>📖 Enciclopédia do Churrasco</h1>
<form class="filtros" method="get">
    <div>
        <label for="animal">Filtrar por animal</label>
        <select name="animal" id="animal" onchange="this.form.submit()">
            <option value="">Todos</option>
            <?php foreach ($animais as $a): ?>
                <option value="<?= e($a) ?>" <?= $animal === $a ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div><button class="botao">Filtrar</button></div>
</form>

<h2>Raças</h2>
<div class="grade">
    <?php foreach ($racas as $r): ?>
        <div class="card">
            <div class="icone"><?= $icone[$r['animal']] ?></div>
            <span class="etiqueta"><?= e($r['animal']) ?></span>
            <h3><?= e($r['nome']) ?></h3>
            <p>📍 <?= e($r['origem']) ?></p>
            <p><?= e($r['caracteristicas']) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2>Cortes</h2>
<div class="bloco-foto">
    <img src="assets/img/mapa-cortes-bovinos.jpg" alt="Mapa dos principais cortes de carne bovina">
    <div>
        <h3>Mapa dos cortes bovinos</h3>
        <p>Picanha, contra-filé, fraldinha, costela, filé mignon, acém, paleta, peito e outros: veja onde cada corte fica no boi antes de consultar a tabela.</p>
    </div>
</div>
<div class="tabela-wrap"><table>
    <tr><th>Corte</th><th>Animal</th><th>Região</th><th>Ponto ideal</th><th>Fogo</th><th>Descrição</th></tr>
    <?php foreach ($cortes as $c): ?>
        <tr>
            <td><strong><?= e($c['nome']) ?></strong></td><td><?= e($c['animal']) ?></td><td><?= e($c['regiao']) ?></td>
            <td><?= e($c['ponto_ideal']) ?></td><td><?= e($c['tipo_fogo']) ?></td><td><?= e($c['descricao']) ?></td>
        </tr>
    <?php endforeach; ?>
</table></div>

<h2>Temperos</h2>
<div class="bloco-foto">
    <img src="assets/img/bifes-temperados.jpg" alt="Bifes com tempero e alecrim">
    <div>
        <h3>A arte de temperar</h3>
        <p>Sal, pimenta, alecrim e um bom rub: o tempero certo realça a carne sem esconder o sabor.</p>
    </div>
</div>
<div class="grade">
    <?php foreach ($temperos as $t): ?>
        <div class="card">
            <span class="etiqueta"><?= e($t['tipo']) ?></span>
            <h3>🧂 <?= e($t['nome']) ?></h3>
            <p>Combina com: <?= e($t['combina_com']) ?></p>
            <p><?= e($t['descricao']) ?></p>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'includes/rodape.php'; ?>
