<?php
// includes/funcoes.php
// Funções e constantes usadas em todo o sistema.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const CATEGORIAS   = ['Cortes', 'Fogo', 'Temperos', 'Facas', 'Maturação', 'Técnica', 'Gestão'];
const STATUS_ALUNO = ['ativo' => 'Ativo', 'trancado' => 'Trancado', 'formado' => 'Formado'];
const IDADE_MINIMA = 16;   // regra de negócio: quem manuseia facas precisa ter 16+
const IDADE_MAXIMA = 100;  // regra de negócio: evita datas absurdas (ex.: ano 1243)
const POR_PAGINA   = 8;

// Fotos disponíveis (arquivo => descrição). Ficam em assets/img/.
const IMAGENS = [
    'mapa-cortes-bovinos.jpg' => 'Mapa dos cortes bovinos',
    'bife-chama-grelha.jpg'   => 'Bife na grelha com chamas',
    'picanha-fatiada.jpg'     => 'Picanha fatiada com chimichurri',
    'carne-na-pinca.jpg'      => 'Carne na pinça sobre o fogo',
    'facas.jpg'               => 'Facas de açougueiro',
    'bifes-temperados.jpg'    => 'Bifes temperados',
    'grelha-fumaca.jpg'       => 'Grelha com fumaça',
    'bifes-marmore.jpg'       => 'Bifes marmorizados na grelha',
    'espeto-brasa.jpg'        => 'Espeto na brasa',
];
const IMAGEM_PADRAO = 'grelha-fumaca.jpg';

// Escapa texto antes de mostrar no HTML (proteção contra XSS)
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function dinheiro($valor)
{
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}

function redirecionar($url)
{
    header('Location: ' . $url);
    exit;
}

// Mensagens de sucesso/erro que sobrevivem a um redirecionamento
function definirMensagem($tipo, $texto)
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function exibirMensagem()
{
    if (isset($_SESSION['mensagem'])) {
        $m = $_SESSION['mensagem'];
        echo '<div class="alerta alerta-' . e($m['tipo']) . '">' . e($m['texto']) . '</div>';
        unset($_SESSION['mensagem']);
    }
}

// Monta links mantendo pesquisa, filtros e ordenação (ignora valores vazios)
function montarLink($arquivo, $params)
{
    $params = array_filter($params, function ($v) {
        return $v !== '' && $v !== 0 && $v !== null;
    });
    return $arquivo . ($params ? '?' . http_build_query($params) : '');
}

// Devolve o caminho da imagem (se o nome não for válido, usa a padrão)
function imagemCurso($arquivo, $base = '')
{
    if (!array_key_exists($arquivo, IMAGENS)) {
        $arquivo = IMAGEM_PADRAO;
    }
    return $base . 'assets/img/' . $arquivo;
}

function idadeEmAnos($dataNascimento)
{
    return (new DateTime($dataNascimento))->diff(new DateTime('today'))->y;
}

// ---------- ALUNOS ----------

function lerDadosAluno($post)
{
    return [
        'nome'            => trim($post['nome'] ?? ''),
        'email'           => trim($post['email'] ?? ''),
        'data_nascimento' => trim($post['data_nascimento'] ?? ''),
        'cidade'          => trim($post['cidade'] ?? ''),
        'curso_id'        => trim($post['curso_id'] ?? ''),
        'status'          => trim($post['status'] ?? 'ativo'),
    ];
}

// Devolve uma lista de erros. Lista vazia = dados válidos.
// $idAtual = 0 significa CADASTRO novo; $idAtual > 0 significa EDIÇÃO.
function validarAluno($d, $pdo, $idAtual = 0)
{
    $erros = [];

    // Nome (só letras, espaços, hífen e apóstrofo)
    if ($d['nome'] === '') {
        $erros[] = 'O nome é obrigatório.';
    } elseif (mb_strlen($d['nome']) < 3 || mb_strlen($d['nome']) > 100) {
        $erros[] = 'O nome deve ter entre 3 e 100 caracteres.';
    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $d['nome'])) {
        $erros[] = 'O nome deve conter apenas letras (sem números ou símbolos).';
    }

    // E-mail (formato + único)
    if ($d['email'] === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'O e-mail informado é inválido.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM alunos WHERE email = :email AND id <> :id');
        $stmt->bindValue(':email', $d['email']);
        $stmt->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            $erros[] = 'Já existe um aluno com este e-mail.';
        }
    }

    // Data de nascimento (formato, futuro, idade mínima e máxima)
    $data = DateTime::createFromFormat('Y-m-d', $d['data_nascimento']);
    if ($d['data_nascimento'] === '') {
        $erros[] = 'A data de nascimento é obrigatória.';
    } elseif (!$data || $data->format('Y-m-d') !== $d['data_nascimento']) {
        $erros[] = 'A data de nascimento é inválida.';
    } elseif ($data > new DateTime('today')) {
        $erros[] = 'A data de nascimento não pode estar no futuro.';
    } elseif (idadeEmAnos($d['data_nascimento']) < IDADE_MINIMA) {
        $erros[] = 'Idade mínima para estudar na FIC: ' . IDADE_MINIMA . ' anos (manuseio de facas).';
    } elseif (idadeEmAnos($d['data_nascimento']) > IDADE_MAXIMA) {
        $erros[] = 'Data de nascimento inválida: a idade máxima aceita é ' . IDADE_MAXIMA . ' anos.';
    }

    // Cidade (só letras, espaços, hífen e apóstrofo)
    if ($d['cidade'] === '') {
        $erros[] = 'A cidade é obrigatória.';
    } elseif (mb_strlen($d['cidade']) < 2 || mb_strlen($d['cidade']) > 80) {
        $erros[] = 'A cidade deve ter entre 2 e 80 caracteres.';
    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $d['cidade'])) {
        $erros[] = 'A cidade deve conter apenas letras (sem números ou símbolos).';
    }

    // Status
    if (!array_key_exists($d['status'], STATUS_ALUNO)) {
        $erros[] = 'Status inválido.';
    } elseif ($idAtual === 0 && $d['status'] === 'formado') {
        // Regra de negócio: aluno recém-matriculado não pode entrar como formado
        $erros[] = 'Um aluno novo não pode ser matriculado como Formado.';
    }

    // Curso (existe? tem vaga?)
    if (!ctype_digit($d['curso_id'])) {
        $erros[] = 'Selecione um curso.';
    } else {
        $stmt = $pdo->prepare('SELECT vagas FROM cursos WHERE id = :id');
        $stmt->bindValue(':id', (int)$d['curso_id'], PDO::PARAM_INT);
        $stmt->execute();
        $curso = $stmt->fetch();

        if (!$curso) {
            $erros[] = 'O curso selecionado não existe.';
        } elseif ($d['status'] === 'ativo') {
            // Regra de negócio 1: só matricula se houver vaga
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM alunos WHERE curso_id = :curso AND status = 'ativo' AND id <> :id");
            $stmt->bindValue(':curso', (int)$d['curso_id'], PDO::PARAM_INT);
            $stmt->bindValue(':id', $idAtual, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->fetchColumn() >= $curso['vagas']) {
                $erros[] = 'Este curso não tem mais vagas disponíveis.';
            }
        }
    }

    return $erros;
}

// ---------- CURSOS ----------

function lerDadosCurso($post)
{
    return [
        'nome'          => trim($post['nome'] ?? ''),
        'descricao'     => trim($post['descricao'] ?? ''),
        'categoria'     => trim($post['categoria'] ?? ''),
        'carga_horaria' => trim($post['carga_horaria'] ?? ''),
        'vagas'         => trim($post['vagas'] ?? ''),
        'preco'         => str_replace(',', '.', trim($post['preco'] ?? '')),
        'professor_id'  => trim($post['professor_id'] ?? ''),
        'imagem'        => trim($post['imagem'] ?? IMAGEM_PADRAO),
    ];
}

function validarCurso($d, $pdo, $idAtual = 0)
{
    $erros = [];

    if ($d['nome'] === '') {
        $erros[] = 'O nome do curso é obrigatório.';
    } elseif (mb_strlen($d['nome']) < 5 || mb_strlen($d['nome']) > 120) {
        $erros[] = 'O nome do curso deve ter entre 5 e 120 caracteres.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM cursos WHERE nome = :nome AND id <> :id');
        $stmt->bindValue(':nome', $d['nome']);
        $stmt->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            $erros[] = 'Já existe um curso com este nome.';
        }
    }

    if (mb_strlen($d['descricao']) > 500) {
        $erros[] = 'A descrição pode ter no máximo 500 caracteres.';
    }

    if (!in_array($d['categoria'], CATEGORIAS, true)) {
        $erros[] = 'Selecione uma categoria válida.';
    }

    // Regra de negócio 5: carga horária entre 20h e 400h
    if (!ctype_digit($d['carga_horaria']) || $d['carga_horaria'] < 20 || $d['carga_horaria'] > 400) {
        $erros[] = 'A carga horária deve ser um número inteiro entre 20 e 400.';
    }

    if (!ctype_digit($d['vagas']) || $d['vagas'] < 1 || $d['vagas'] > 200) {
        $erros[] = 'As vagas devem ser um número inteiro entre 1 e 200.';
    }

    // Regra de negócio 1 (consistência): ao editar, não reduzir as vagas abaixo do número de alunos ativos
    if ($idAtual > 0 && ctype_digit($d['vagas'])) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM alunos WHERE curso_id = :id AND status = 'ativo'");
        $stmt->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $stmt->execute();
        $ativos = (int)$stmt->fetchColumn();
        if ((int)$d['vagas'] < $ativos) {
            $erros[] = "Não é possível ter menos de $ativos vaga(s): já existem $ativos aluno(s) ativo(s) neste curso.";
        }
    }

    if (!is_numeric($d['preco']) || $d['preco'] < 0) {
        $erros[] = 'O preço deve ser um número maior ou igual a zero.';
    }

    if (!array_key_exists($d['imagem'], IMAGENS)) {
        $erros[] = 'Selecione uma imagem válida para o curso.';
    }

    if (!ctype_digit($d['professor_id'])) {
        $erros[] = 'Selecione um professor.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM professores WHERE id = :id');
        $stmt->bindValue(':id', (int)$d['professor_id'], PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $erros[] = 'O professor selecionado não existe.';
        }
    }

    return $erros;
}
