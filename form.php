<?php
// alunos/form.php - formulário usado no cadastro e na edição
// Espera: $aluno, $erros, $cursos, $tituloAcao
// Na edição, o editar.php define $id; no cadastro ele não existe.
$emEdicao = isset($id) && $id > 0;
?>
<h1><?= e($tituloAcao) ?></h1>

<?php if ($erros): ?>
    <div class="alerta alerta-erro">
        <strong>Corrija os problemas abaixo:</strong>
        <ul class="lista-erros">
            <?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="formulario" method="post" novalidate>
    <div class="campo"><label for="nome">Nome completo *</label>
        <input type="text" id="nome" name="nome" maxlength="100" value="<?= e($aluno['nome']) ?>"></div>
    <div class="campo"><label for="email">E-mail *</label>
        <input type="text" id="email" name="email" value="<?= e($aluno['email']) ?>"></div>
    <div class="campo"><label for="data_nascimento">Data de nascimento * (de <?= IDADE_MINIMA ?> a <?= IDADE_MAXIMA ?> anos)</label>
        <input type="date" id="data_nascimento" name="data_nascimento"
               min="<?= date('Y-m-d', strtotime('-' . IDADE_MAXIMA . ' years')) ?>"
               max="<?= date('Y-m-d', strtotime('-' . IDADE_MINIMA . ' years')) ?>"
               value="<?= e($aluno['data_nascimento']) ?>"></div>
    <div class="campo"><label for="cidade">Cidade *</label>
        <input type="text" id="cidade" name="cidade" maxlength="80" value="<?= e($aluno['cidade']) ?>"></div>
    <div class="campo"><label for="curso_id">Curso *</label>
        <select id="curso_id" name="curso_id">
            <option value="">Selecione...</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (string)$aluno['curso_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div class="campo"><label for="status">Status *</label>
        <select id="status" name="status">
            <?php foreach (STATUS_ALUNO as $valor => $rotulo): ?>
                <?php if ($valor === 'formado' && !$emEdicao) continue; // aluno novo não pode ser "Formado" ?>
                <option value="<?= $valor ?>" <?= $aluno['status'] === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
            <?php endforeach; ?>
        </select></div>
    <button class="botao" type="submit">Salvar</button>
    <a class="botao botao-claro" href="listar.php">Cancelar</a>
</form>
