<?php
// includes/paginacao.php
// Espera: $pagina, $totalPaginas, $arquivo, $parametros (pesquisa/filtros/ordem a preservar)
if ($totalPaginas > 1): ?>
    <nav class="paginacao">
        <?php if ($pagina > 1): ?>
            <a href="<?= e(montarLink($arquivo, $parametros + ['pagina' => $pagina - 1])) ?>">« Anterior</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <a href="<?= e(montarLink($arquivo, $parametros + ['pagina' => $i])) ?>" class="<?= $i === $pagina ? 'atual' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($pagina < $totalPaginas): ?>
            <a href="<?= e(montarLink($arquivo, $parametros + ['pagina' => $pagina + 1])) ?>">Próxima »</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
