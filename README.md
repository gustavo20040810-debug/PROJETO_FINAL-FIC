# 🔥 FIC — Faculdade Interplanetária do Churrasco

> **"Do pasto à brasa, de planeta em planeta."**

Projeto Final **My Crazy University** (PHP + MySQL + PDO).

## Integrantes
- Gustavo *(acrescente aqui os demais integrantes do grupo, se houver)*

## Tema
Uma universidade fictícia que forma os melhores **churrasqueiros e açougueiros do universo**: cortes de carne, raças de boi, porco, cordeiro e aves, temperos, fogo, facas, maturação e gestão de açougue. Visual em tons de carvão, brasa e ouro.

## O que o sistema tem
| Recurso | Onde |
|---|---|
| Página inicial | `index.php` |
| Página institucional (história, missão, visão, valores, unidades, professores, curiosidades) | `institucional.php` |
| Enciclopédia (raças, cortes e temperos, com filtro por animal) | `enciclopedia.php` |
| **CRUD de Cursos** (14 cursos) | `cursos/` |
| **CRUD de Alunos** (48 alunos) com pesquisa `LIKE`, filtros, ordenação e paginação | `alunos/` |
| **Dashboard** com 7 gráficos e 6 indicadores, direto do MySQL | `dashboard.php` |
| Página de detalhes do curso, com foto, professor e vagas | `cursos/ver.php` |
| Fotos nos cursos, enciclopédia e galeria | `assets/img/` |
| Transição de tela (cortina de brasa) | `assets/js/transicao.js` + `estilo.css` |
| Documentação técnica, diagramas e evidências de testes | `docs/` |

## Tecnologias
PHP 8 · MySQL/MariaDB · PDO · HTML5 · CSS3 (sem frameworks, sem bibliotecas externas de gráficos)

## Como executar (XAMPP)
1. Instale e abra o **XAMPP**. Inicie **Apache** e **MySQL**.
2. Copie a pasta do projeto para `C:\xampp\htdocs\fic` (o nome da pasta pode ser outro).
3. **Criar o banco:** abra `http://localhost/phpmyadmin`, clique em **Importar**, escolha o arquivo `sql/banco.sql` e clique em **Executar**.
   (Ele cria o banco `fic_churrasco`, as tabelas e os dados iniciais.)
4. **Configurar a conexão:** abra `config/conexao.php`. Por padrão do XAMPP: usuário `root`, senha vazia, host `localhost`. Se o seu for diferente, altere as 4 variáveis do topo.
5. Acesse `http://localhost/fic/` no navegador.

> Requisitos: PHP 7.4+ com as extensões `pdo_mysql` e `mbstring` (ambas já vêm ativadas no XAMPP).

## Estrutura de pastas
```
fic/
├── index.php, institucional.php, enciclopedia.php, dashboard.php
├── config/conexao.php          # conexão PDO
├── includes/                   # cabeçalho, rodapé, paginação e funções (validações)
├── alunos/                     # listar, cadastrar, editar, excluir, form
├── cursos/                     # listar, cadastrar, editar, excluir, form
├── assets/css/estilo.css       # identidade visual
├── assets/js/transicao.js      # transição de tela
├── assets/img/                 # fotos do site
├── sql/banco.sql               # criação do banco + dados
└── docs/                       # DOCUMENTACAO.md, GUIA_PROVA.md, diagramas e evidências
```

## Documentação
- 📄 [Documentação técnica completa (Parte 2)](docs/DOCUMENTACAO.md)
- 🧭 Fluxograma: [docs/fluxograma.svg](docs/fluxograma.svg) · Modelo lógico: [docs/modelo_logico.svg](docs/modelo_logico.svg)
- 🧪 Evidências dos testes: [docs/evidencias/](docs/evidencias/)
- 📚 [Guia de estudo para a prova](docs/GUIA_PROVA.md)
