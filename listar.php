<?php
// alunos/listar.php - consulta com pesquisa (LIKE), filtros, ordenação e paginação
require_once '../config/conexao.php';
require_once '../includes/funcoes.php';
$base = '../'; $tituloPagina = 'Alunos'; $menu = 'alunos';

// 1) Lê pesquisa, filtros, ordenação e página da URL (GET)
$busca        = trim($_GET['busca'] ?? '');
$cursoFiltro  = (int)($_GET['curso'] ?? 0);
$statusFiltro = $_GET['status'] ?? '';
$ordem        = $_GET['ordem'] ?? 'nome_az';
$pagina       = max(1, (int)($_GET['pagina'] ?? 1));

// Ordenação: só aceita valores da lista (nunca coloca texto do usuário no ORDER BY)
$ordens = [
    'nome_az' => 'a.nome ASC',
    'nome_za' => 'a.nome DESC',
    'recente' => 'a.data_matricula DESC, a.id DESC',
    'antigo'  => 'a.data_matricula ASC, a.id ASC',
];
if (!isset($ordens[$ordem])) { $ordem = 'nome_az'; }
if (!array_key_exists($statusFiltro, STATUS_ALUNO)) { $statusFiltro = ''; }

// 2) Monta o WHERE de acordo com o que foi preenchido
$condicoes = [];
if ($busca !== '') {
    // dois nomes de parâmetro diferentes (o PDO sem emulação não aceita repetir o mesmo)
    $condicoes[] = '(a.nome LIKE :busca_nome OR a.email LIKE :busca_email)';
}
if ($cursoFiltro > 0)    { $condicoes[] = 'a.curso_id = :curso'; }
if ($statusFiltro !== '') { $condicoes[] = 'a.status = :status'; }
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// Função que entrega os mesmos parâmetros às duas consultas (contagem e listagem)
function bindFiltros($stmt, $busca, $cursoFiltro, $statusFiltro)
{
    if ($busca !== '') {
        $stmt->bindValue(':busca_nome', '%' . $busca . '%');
        $stmt->bindValue(':busca_email', '%' . $busca . '%');
    }
    if ($cursoFiltro > 0)     { $stmt->bindValue(':curso', $cursoFiltro, PDO::PARAM_INT); }
    if ($statusFiltro !== '') { $stmt->bindValue(':status', $statusFiltro); }
}

// 3) Conta o total para saber quantas páginas existem
$stmt = $pdo->prepare("SELECT COUNT(*) FROM alunos a $where");
bindFiltros($stmt, $busca, $cursoFiltro, $statusFiltro);
$stmt->execute();
$total        = (int)$stmt->fetchColumn();
$totalPaginas = max(1, (int)ceil($total / POR_PAGINA));
$pagina       = min($pagina, $totalPaginas);
$offset       = ($pagina - 1) * POR_PAGINA;

// 4) Busca só os registros da página atual (LIMIT + OFFSET)
$sql = "SELECT a.id, a.nome, a.email, a.cidade, a.status, a.data_matricula, c.nome AS curso
        FROM alunos a INNER JOIN cursos c ON c.id = a.curso_id
        $where ORDER BY {$ordens[$ordem]} LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
bindFiltros($stmt, $busca, $cursoFiltro, $statusFiltro);
$stmt->bindValue(':limite', POR_PAGINA, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$alunos = $stmt->fetchAll();

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();

// Parâmetros que precisam ser preservados ao trocar de página
$parametros = ['busca' => $busca, 'curso' => $cursoFiltro, 'status' => $statusFiltro, 'ordem' => $ordem];
$arquivo    = 'listar.php';

include '../includes/cabecalho.php';
?>
<div class="topo-lista">
    <h1>🧑‍🍳 Alunos</h1>
    <a class="botao" href="cadastrar.php">+ Nova matrícula</a>
</div>

<form class="filtros" method="get">
    <div><label for="busca">Pesquisar (nome ou e-mail)</label>
        <input type="text" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="ex.: silv"></div>
    <div><label for="curso">Curso</label>
        <select id="curso" name="curso">
            <option value="0">Todos</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $cursoFiltro === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div><label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            <?php foreach (STATUS_ALUNO as $valor => $rotulo): ?>
                <option value="<?= $valor ?>" <?= $statusFiltro === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
            <?php endforeach; ?>
        </select></div>
    <div><label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <option value="nome_az" <?= $ordem === 'nome_az' ? 'selected' : '' ?>>Nome A-Z</option>
            <option value="nome_za" <?= $ordem === 'nome_za' ? 'selected' : '' ?>>Nome Z-A</option>
            <option value="recente" <?= $ordem === 'recente' ? 'selected' : '' ?>>Mais recente</option>
            <option value="antigo"  <?= $ordem === 'antigo' ? 'selected' : '' ?>>Mais antigo</option>
        </select></div>
    <div><button class="botao">Aplicar</button> <a class="botao botao-claro" href="listar.php">Limpar</a></div>
</form>

<p><?= $total ?> aluno(s) encontrado(s) · página <?= $pagina ?> de <?= $totalPaginas ?></p>

<div class="tabela-wrap"><table>
    <tr><th>Nome</th><th>E-mail</th><th>Curso</th><th>Cidade</th><th>Status</th><th>Matrícula</th><th>Ações</th></tr>
    <?php if (!$alunos): ?>
        <tr><td colspan="7">Nenhum aluno encontrado.</td></tr>
    <?php endif; ?>
    <?php foreach ($alunos as $a): ?>
        <tr>
            <td><?= e($a['nome']) ?></td>
            <td><?= e($a['email']) ?></td>
            <td><?= e($a['curso']) ?></td>
            <td><?= e($a['cidade']) ?></td>
            <td><span class="selo selo-<?= e($a['status']) ?>"><?= e(STATUS_ALUNO[$a['status']]) ?></span></td>
            <td><?= e(date('d/m/Y', strtotime($a['data_matricula']))) ?></td>
            <td class="acoes">
                <a class="botao botao-peq" href="editar.php?id=<?= $a['id'] ?>">Editar</a>
                <a class="botao botao-peq botao-perigo" href="excluir.php?id=<?= $a['id'] ?>">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table></div>

<?php include '../includes/paginacao.php'; ?>
<?php include '../includes/rodape.php'; ?>
