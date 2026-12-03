-- sql/banco.sql  |  Faculdade Interplanetária do Churrasco (FIC)
-- Importe este arquivo no phpMyAdmin (aba Importar) ou rode: mysql -u root < sql/banco.sql

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS fic_churrasco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fic_churrasco;

DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS cursos;
DROP TABLE IF EXISTS professores;
DROP TABLE IF EXISTS racas;
DROP TABLE IF EXISTS cortes;
DROP TABLE IF EXISTS temperos;

CREATE TABLE professores (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    titulo        VARCHAR(60)  NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    unidade       VARCHAR(60)  NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE cursos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(120) NOT NULL UNIQUE,
    descricao     VARCHAR(500),
    categoria     ENUM('Cortes','Fogo','Temperos','Facas','Maturação','Técnica','Gestão') NOT NULL,
    carga_horaria INT NOT NULL,
    vagas         INT NOT NULL,
    preco         DECIMAL(8,2) NOT NULL,
    imagem        VARCHAR(60) NOT NULL DEFAULT 'grelha-fumaca.jpg',
    professor_id  INT NOT NULL,
    CONSTRAINT ck_curso_carga CHECK (carga_horaria BETWEEN 20 AND 400),
    CONSTRAINT ck_curso_vagas CHECK (vagas BETWEEN 1 AND 200),
    CONSTRAINT ck_curso_preco CHECK (preco >= 0),
    CONSTRAINT fk_curso_professor FOREIGN KEY (professor_id)
        REFERENCES professores(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE alunos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(100) NOT NULL,
    email           VARCHAR(120) NOT NULL UNIQUE,
    data_nascimento DATE NOT NULL,
    cidade          VARCHAR(80) NOT NULL,
    status          ENUM('ativo','trancado','formado') NOT NULL DEFAULT 'ativo',
    data_matricula  DATE NOT NULL,
    curso_id        INT NOT NULL,
    CONSTRAINT fk_aluno_curso FOREIGN KEY (curso_id)
        REFERENCES cursos(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE racas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(60) NOT NULL,
    animal          ENUM('Bovino','Suíno','Ovino','Caprino','Ave') NOT NULL,
    origem          VARCHAR(60) NOT NULL,
    caracteristicas VARCHAR(255) NOT NULL
);

CREATE TABLE cortes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(60) NOT NULL,
    animal      ENUM('Bovino','Suíno','Ovino','Ave') NOT NULL,
    regiao      VARCHAR(60) NOT NULL,
    ponto_ideal VARCHAR(40) NOT NULL,
    tipo_fogo   VARCHAR(40) NOT NULL,
    descricao   VARCHAR(255) NOT NULL
);

CREATE TABLE temperos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(60) NOT NULL,
    tipo        ENUM('Sal','Erva','Pimenta','Molho','Mistura') NOT NULL,
    combina_com VARCHAR(100) NOT NULL,
    descricao   VARCHAR(255) NOT NULL
);

INSERT INTO professores (nome, titulo, especialidade, unidade, email) VALUES
('Zé do Fogo',            'Grão-Mestre da Brasa',     'Controle de fogo e carvão',        'Campus Terra',    'ze.fogo@fic.edu'),
('Brasilina Costela',     'Doutora em Costelas',      'Costela bovina e suína',           'Campus Marte',    'brasilina@fic.edu'),
('Tião da Picanha',       'Professor Titular',        'Cortes nobres e picanha',          'Campus Terra',    'tiao.picanha@fic.edu'),
('Aurélio Facão',         'Mestre Cuteleiro',         'Facas, afiação e desossa',         'Campus Saturno',  'aurelio.facao@fic.edu'),
('Rodrigo Pampa',         'Chef Campeiro',            'Churrasco gaúcho e fogo de chão',  'Campus Pampa',    'rodrigo.pampa@fic.edu'),
('Chiquinha dos Temperos','Alquimista de Sabores',    'Temperos, sais e chimichurri',     'Campus Marte',    'chiquinha@fic.edu'),
('Maturino Dry',          'Doutor em Maturação',      'Dry aged e câmaras de frio',       'Campus Saturno',  'maturino@fic.edu'),
('Capitão Astro Brasa',   'Comandante Espacial',      'Gestão de açougue e rodízio',      'Campus Júpiter',  'astro.brasa@fic.edu');

INSERT INTO cursos (nome, descricao, categoria, carga_horaria, vagas, preco, professor_id, imagem) VALUES
('Anatomia Bovina: Do Boi ao Prato',      'Mapa completo do boi, de dianteiro a traseiro, e onde mora cada corte.',             'Cortes',    80, 25, 1200.00, 3, 'mapa-cortes-bovinos.jpg'),
('Mestre do Fogo: Brasa, Carvão e Lenha', 'Acendimento, tipos de carvão, lenhas nobres e controle de temperatura.',             'Fogo',      60, 30,  950.00, 1, 'bife-chama-grelha.jpg'),
('Picanha Suprema: Ciência e Arte',       'Capa de gordura, fatiamento, sal certo e o ponto perfeito da picanha.',              'Cortes',    40, 20,  780.00, 3, 'picanha-fatiada.jpg'),
('Costela de Fogo de Chão',               'Costela inteira por 8 horas: montagem do fogo, espeto e paciência.',                 'Fogo',      50, 20,  890.00, 2, 'carne-na-pinca.jpg'),
('A Lâmina Sagrada: Facas e Afiação',     'Tipos de faca, chaira, pedra de afiar e segurança no manuseio.',                     'Facas',     30, 25,  620.00, 4, 'facas.jpg'),
('Temperos Ancestrais',                   'Sal grosso, chimichurri, rubs e marinadas de todos os planetas.',                    'Temperos',  35, 30,  540.00, 6, 'bifes-temperados.jpg'),
('Suínos Nobres: Costelinha, Pernil e Bacon', 'Cortes suínos, raças e técnicas de baixa temperatura.',                         'Cortes',    45, 22,  720.00, 2, 'grelha-fumaca.jpg'),
('Dry Aged: A Maturação Secreta',         'Câmara de maturação, umidade, tempo e mofo nobre.',                                  'Maturação', 70, 15, 1500.00, 7, 'bifes-marmore.jpg'),
('Defumação Texana e Smoker',             'Defumadores, madeiras (hickory, macieira) e brisket de 12 horas.',                   'Fogo',      55, 18,  980.00, 1, 'grelha-fumaca.jpg'),
('Ponto Perfeito: Mal, Ao Ponto e Bem',   'Termômetro, descanso da carne e leitura do ponto sem erro.',                         'Técnica',   25, 35,  430.00, 5, 'picanha-fatiada.jpg'),
('Aves e Linguiças Artesanais',           'Frango na brasa, coração, linguiça caseira e embutidos.',                            'Cortes',    40, 25,  610.00, 5, 'espeto-brasa.jpg'),
('Cordeiro e Carnes Raras da Fronteira',  'Cordeiro, cabrito e carnes especiais para churrascos épicos.',                       'Cortes',    45, 12,  860.00, 5, 'carne-na-pinca.jpg'),
('Gestão de Açougue e Casa de Carnes',    'Custos, rendimento de peça, estoque, higiene e atendimento.',                        'Gestão',   100, 40, 1100.00, 8, 'bife-chama-grelha.jpg'),
('Rodízio Interplanetário: Serviço de Espeto', 'Serviço de salão, ritmo de espeto corrido e experiência do cliente.',            'Gestão',    30, 30,  480.00, 8, 'espeto-brasa.jpg');

INSERT INTO racas (nome, animal, origem, caracteristicas) VALUES
('Nelore',      'Bovino', 'Índia (Brasil)',   'Rústica e magra, base do rebanho brasileiro. Carne saborosa e firme.'),
('Angus',       'Bovino', 'Escócia',          'Marmoreio equilibrado e carne macia. Queridinha dos churrascos premium.'),
('Wagyu',       'Bovino', 'Japão',            'Marmoreio extremo, gordura derretendo na boca. Carne de luxo.'),
('Hereford',    'Bovino', 'Inglaterra',       'Muito adaptada ao pampa. Carne suculenta e bem acabada.'),
('Brangus',     'Bovino', 'EUA',              'Cruzamento Angus com Brahman. Resistente ao calor e com bom marmoreio.'),
('Senepol',     'Bovino', 'Ilhas Virgens',    'Pelagem curta, ótima em clima quente. Carne macia.'),
('Charolês',    'Bovino', 'França',           'Grande porte e muito músculo. Rende cortes volumosos.'),
('Chianina',    'Bovino', 'Itália',           'Gigante da Toscana, base da bistecca fiorentina.'),
('Duroc',       'Suíno',  'EUA',              'Carne avermelhada e suculenta, boa gordura intramuscular.'),
('Berkshire',   'Suíno',  'Inglaterra',       'Conhecida como kurobuta. Carne escura, doce e muito macia.'),
('Landrace',    'Suíno',  'Dinamarca',        'Corpo longo, ótima para costelas e lombo.'),
('Large White', 'Suíno',  'Inglaterra',       'Muito produtiva, carne magra e versátil.'),
('Santa Inês',  'Ovino',  'Brasil',           'Ovelha deslanada do Nordeste. Carne macia e sabor suave.'),
('Texel',       'Ovino',  'Holanda',          'Musculosa, carne magra e de ótimo rendimento.'),
('Boer',        'Caprino','África do Sul',    'Cabra de corte, carne macia e sabor marcante.'),
('Caipira',     'Ave',    'Brasil',           'Frango de crescimento lento, carne firme e saborosa.');

INSERT INTO cortes (nome, animal, regiao, ponto_ideal, tipo_fogo, descricao) VALUES
('Picanha',       'Bovino', 'Traseiro',    'Ao ponto',        'Direto, brasa alta',    'Capa de gordura generosa. A rainha do churrasco brasileiro.'),
('Maminha',       'Bovino', 'Traseiro',    'Ao ponto',        'Direto e indireto',     'Macia e suculenta, boa em peça inteira ou em bifes.'),
('Fraldinha',     'Bovino', 'Dianteiro',   'Ao ponto',        'Direto, brasa média',   'Fibras longas e sabor intenso. Fatiar contra a fibra.'),
('Costela',       'Bovino', 'Dianteiro',   'Muito bem passado','Indireto, 6 a 8 horas','Gordura e colágeno que viram maciez com fogo baixo.'),
('Ancho',         'Bovino', 'Traseiro',    'Mal passado',     'Direto, brasa alta',    'Marmoreada e macia, ótima na grelha.'),
('Cupim',         'Bovino', 'Dianteiro',   'Muito bem passado','Indireto, 4 horas',    'Gordura entremeada que derrete no calor suave.'),
('Alcatra',       'Bovino', 'Traseiro',    'Ao ponto',        'Direto, brasa média',   'Magra e versátil, vai bem em bifes e espeto.'),
('Filé Mignon',   'Bovino', 'Lombo',       'Mal passado',     'Direto, brasa média',   'O corte mais macio do boi, com pouca gordura.'),
('Vazio',         'Bovino', 'Traseiro',    'Ao ponto',        'Direto, brasa média',   'Também chamado de fraldão, sabor marcante.'),
('Costelinha',    'Suíno',  'Costela',     'Bem passado',     'Indireto, 3 a 4 horas', 'Clássico com barbecue ou sal e limão.'),
('Pernil',        'Suíno',  'Traseiro',    'Bem passado',     'Indireto, 5 horas',     'Peça grande e suculenta, desfia fácil.'),
('Panceta',       'Suíno',  'Barriga',     'Bem passado',     'Indireto, 3 horas',     'Barriga com couro crocante e carne macia.'),
('Copa Lombo',    'Suíno',  'Pescoço',     'Ao ponto',        'Direto, brasa média',   'Marmoreada e macia, queridinha na chapa.'),
('Bisteca',       'Suíno',  'Lombo',       'Bem passado',     'Direto, brasa média',   'Corte com osso, rápido e saboroso.'),
('Carré',         'Ovino',  'Costela',     'Rosado',          'Direto, brasa média',   'Costeletas de cordeiro, finas e elegantes.'),
('Paleta',        'Ovino',  'Dianteiro',   'Bem passado',     'Indireto, 4 horas',     'Sabor forte, ideal para assar devagar.'),
('Sobrecoxa',     'Ave',    'Coxa',        'Bem passado',     'Indireto, 1 hora',      'Suculenta e difícil de errar.'),
('Coração',       'Ave',    'Vísceras',    'Ao ponto',        'Direto, brasa alta',    'Espetinho clássico de roda de churrasco.');

INSERT INTO temperos (nome, tipo, combina_com, descricao) VALUES
('Sal Grosso',        'Sal',     'Todas as carnes bovinas',    'O tempero oficial do churrasco. Salgar pouco antes de assar.'),
('Flor de Sal',       'Sal',     'Picanha, ancho, cordeiro',   'Sal em flocos para finalizar a carne ainda quente.'),
('Chimichurri',       'Molho',   'Fraldinha, vazio, linguiça', 'Salsinha, alho, orégano, vinagre e azeite. Argentino de coração.'),
('Vinagrete',         'Molho',   'Costela, picanha',           'Tomate, cebola, pimentão e vinagre. Corta a gordura.'),
('Pimenta-do-reino',  'Pimenta', 'Bisteca, filé, costelinha',  'Moída na hora, aroma e picância suave.'),
('Páprica Defumada',  'Pimenta', 'Costelinha, frango, brisket','Dá sabor de fumaça mesmo sem defumador.'),
('Alecrim',           'Erva',    'Cordeiro, pernil, frango',   'Aroma forte. Vai bem em marinadas e na brasa.'),
('Tomilho',           'Erva',    'Suínos e aves',              'Sabor discreto e herbáceo.'),
('Rub Texano',        'Mistura', 'Brisket, costela',           'Sal, pimenta, alho em pó e páprica. Simples e poderoso.'),
('Marinada de Alho',  'Mistura', 'Frango, coração, linguiça',  'Alho, limão, óleo e ervas. Marinar de 2 a 6 horas.');

INSERT INTO alunos (nome, email, data_nascimento, cidade, status, data_matricula, curso_id) VALUES
('Ana Rocha','ana.rocha1@email.com','1998-10-18','Ponta Grossa','ativo','2026-05-05',4),
('Bruno Silva','bruno.silva2@email.com','1990-11-14','Maringá','ativo','2026-06-24',11),
('Carlos Rocha','carlos.rocha3@email.com','1985-11-28','Pinhais','trancado','2026-06-05',4),
('Daniela Santos','daniela.santos4@email.com','1997-06-08','Curitiba','formado','2026-11-19',8),
('Eduardo Silva','eduardo.silva5@email.com','2002-02-17','Curitiba','formado','2026-05-21',5),
('Fernanda Ribeiro','fernanda.ribeiro6@email.com','1995-11-14','Colombo','ativo','2026-08-23',11),
('Gabriel Silva','gabriel.silva7@email.com','2004-07-28','Joinville','ativo','2026-08-20',5),
('Helena Oliveira','helena.oliveira8@email.com','2002-09-23','Curitiba','ativo','2026-11-02',2),
('Igor Costa','igor.costa9@email.com','1987-09-11','Curitiba','ativo','2026-05-14',6),
('Juliana Costa','juliana.costa10@email.com','1986-06-04','São José dos Pinhais','ativo','2026-10-08',8),
('Kauã Oliveira','kaua.oliveira11@email.com','2004-11-23','Joinville','ativo','2026-08-12',5),
('Larissa Ribeiro','larissa.ribeiro12@email.com','1986-03-19','São José dos Pinhais','trancado','2026-05-17',7),
('Marcos Gomes','marcos.gomes13@email.com','2003-03-27','Campo Largo','ativo','2026-09-02',12),
('Natália Silva','natalia.silva14@email.com','1998-03-03','São José dos Pinhais','ativo','2026-07-06',7),
('Otávio Souza','otavio.souza15@email.com','1985-11-14','Araucária','ativo','2026-09-01',14),
('Paula Ribeiro','paula.ribeiro16@email.com','2002-12-13','São José dos Pinhais','ativo','2026-05-04',6),
('Rafael Santos','rafael.santos17@email.com','1989-10-17','Porto Alegre','ativo','2026-08-13',4),
('Sabrina Carvalho','sabrina.carvalho18@email.com','2005-02-24','Curitiba','ativo','2026-06-23',12),
('Thiago Silva','thiago.silva19@email.com','1987-04-09','Ponta Grossa','ativo','2026-07-14',7),
('Vanessa Santos','vanessa.santos20@email.com','2001-12-04','Colombo','ativo','2026-05-01',8),
('Wesley Santos','wesley.santos21@email.com','2008-03-02','Campo Largo','ativo','2026-09-22',2),
('Yasmin Almeida','yasmin.almeida22@email.com','2001-01-02','Joinville','ativo','2026-08-16',13),
('Lucas Souza','lucas.souza23@email.com','1995-03-08','Curitiba','trancado','2026-05-18',12),
('Camila Pereira','camila.pereira24@email.com','2001-08-27','Ponta Grossa','ativo','2026-09-24',7),
('Diego Lima','diego.lima25@email.com','1993-11-10','Ponta Grossa','trancado','2026-11-19',13),
('Isabela Carvalho','isabela.carvalho26@email.com','1986-01-20','Pinhais','ativo','2026-11-10',14),
('Mateus Gomes','mateus.gomes27@email.com','2003-05-17','Campo Largo','formado','2026-10-14',4),
('Patrícia Gomes','patricia.gomes28@email.com','1991-08-10','Joinville','trancado','2026-05-01',10),
('Renato Souza','renato.souza29@email.com','2008-11-20','São José dos Pinhais','formado','2026-11-19',1),
('Tatiana Oliveira','tatiana.oliveira30@email.com','2007-02-25','Londrina','ativo','2026-10-23',11),
('Ana Souza Ribeiro','ana.souza31@email.com','2005-04-25','Porto Alegre','ativo','2026-08-09',7),
('Bruno Pereira Carvalho','bruno.pereira32@email.com','2000-11-03','Colombo','ativo','2026-07-15',2),
('Carlos Pereira Oliveira','carlos.pereira33@email.com','2002-04-24','Londrina','ativo','2026-10-19',12),
('Daniela Oliveira Barbosa','daniela.oliveira34@email.com','2003-10-15','Ponta Grossa','formado','2026-05-15',8),
('Eduardo Pereira Santos','eduardo.pereira35@email.com','2008-08-16','São José dos Pinhais','formado','2026-06-06',12),
('Fernanda Pereira Souza','fernanda.pereira36@email.com','2008-11-26','Curitiba','ativo','2026-06-25',10),
('Gabriel Souza Pereira','gabriel.souza37@email.com','1992-10-15','Pinhais','ativo','2026-11-04',13),
('Helena Carvalho Lima','helena.carvalho38@email.com','1998-09-07','São Paulo','ativo','2026-07-07',10),
('Igor Souza Rocha','igor.souza39@email.com','1989-09-13','São Paulo','trancado','2026-07-16',10),
('Juliana Souza Ribeiro','juliana.souza40@email.com','1986-05-05','São Paulo','ativo','2026-09-21',9),
('Kauã Lima Martins','kaua.lima41@email.com','2003-06-28','Porto Alegre','ativo','2026-10-23',8),
('Larissa Martins Silva','larissa.martins42@email.com','2008-07-23','Curitiba','ativo','2026-05-24',11),
('Marcos Lima Oliveira','marcos.lima43@email.com','1996-04-19','Curitiba','formado','2026-06-17',12),
('Natália Moreira Rocha','natalia.moreira44@email.com','1998-09-03','Campo Largo','ativo','2026-11-05',10),
('Otávio Silva Santos','otavio.silva45@email.com','2004-08-16','Porto Alegre','trancado','2026-06-05',9),
('Paula Almeida Souza','paula.almeida46@email.com','1997-07-09','Araucária','formado','2026-05-23',13),
('Rafael Costa Gomes','rafael.costa47@email.com','1997-10-07','Araucária','ativo','2026-05-15',5),
('Sabrina Oliveira Carvalho','sabrina.oliveira48@email.com','1989-06-19','Joinville','ativo','2026-05-12',11);
