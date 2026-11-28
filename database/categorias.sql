USE racialize_direitos;

-- Categorias iniciais. Pode ser executado mais de uma vez sem duplicá-las.
INSERT INTO categoria (nome, descricao)
SELECT 'Entenda o racismo', 'Conceitos, história e formas de manifestação do racismo.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE nome = 'Entenda o racismo');

INSERT INTO categoria (nome, descricao)
SELECT 'Conheça seus direitos', 'Leis e garantias de proteção contra a discriminação racial.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE nome = 'Conheça seus direitos');

INSERT INTO categoria (nome, descricao)
SELECT 'Denuncie o racismo', 'Como e onde registrar denúncias de racismo.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE nome = 'Denuncie o racismo');

INSERT INTO categoria (nome, descricao)
SELECT 'Ações afirmativas e cotas', 'Políticas de reparação e inclusão, como as cotas.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE nome = 'Ações afirmativas e cotas');
