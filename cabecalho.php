<?php
// includes/cabecalho.php
// Antes de incluir, defina: $base ('' ou '../'), $tituloPagina e $menu.
require_once __DIR__ . '/funcoes.php';
$base         = $base ?? '';
$tituloPagina = $tituloPagina ?? 'FIC';
$menu         = $menu ?? '';

$itens = [
    'inicio'    => ['index.php', 'Início'],
    'inst'      => ['institucional.php', 'Institucional'],
    'enciclo'   => ['enciclopedia.php', 'Enciclopédia'],
    'cursos'    => ['cursos/listar.php', 'Cursos'],
    'alunos'    => ['alunos/listar.php', 'Alunos'],
    'dashboard' => ['dashboard.php', 'Dashboard'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <script>document.documentElement.className = "js";</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | FIC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/estilo.css">
    <script src="<?= $base ?>assets/js/transicao.js" defer></script>
</head>
<body>
<div class="transicao" aria-hidden="true"><div class="chama">🔥</div><div class="nome">FIC</div></div>
<header class="topo">
    <a class="marca" href="<?= $base ?>index.php">🔥 <span>FIC</span> <small>Faculdade Interplanetária do Churrasco</small></a>
    <nav>
        <?php foreach ($itens as $chave => $item): ?>
            <a href="<?= $base . $item[0] ?>" class="<?= $menu === $chave ? 'ativo' : '' ?>"><?= $item[1] ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main class="conteudo">
<?php exibirMensagem(); ?>
