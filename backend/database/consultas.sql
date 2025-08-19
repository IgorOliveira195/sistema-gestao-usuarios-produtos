-- ======================================================================
-- ARQUIVO DE CONSULTAS SQL - RELATÓRIOS E ANÁLISES
-- Sistema de Gestão de Usuários e Produtos
-- ======================================================================

-- ======================================================================
-- QUERY A: LISTAR OS USUÁRIOS COM MAIS PRODUTOS
-- ======================================================================
-- Esta query lista todos os usuários ordenados pela quantidade de produtos
-- que possuem, do maior para o menor.

SELECT
    u.id as usuario_id,
    u.nome as usuario_nome,
    u.email as usuario_email,
    u.cpf as usuario_cpf,
    TO_CHAR(u.created_at, 'DD/MM/YYYY') as data_cadastro,
    COUNT(p.id) as total_produtos,
    COALESCE(ROUND(SUM(p.preco), 2), 0) as valor_total_produtos
FROM users u
LEFT JOIN produtos p ON u.id = p.user_id
GROUP BY u.id, u.nome, u.email, u.cpf, u.created_at
ORDER BY total_produtos DESC, u.nome ASC;

-- ======================================================================
-- QUERY B: BUSCAR O PRODUTO MAIS CARO POR USUÁRIO
-- ======================================================================
-- Esta query retorna o produto mais caro de cada usuário que possui produtos.

SELECT
    u.id as usuario_id,
    u.nome as usuario_nome,
    u.email as usuario_email,
    p.id as produto_id,
    p.nome as produto_nome,
    p.preco as produto_preco,
    p.descricao as produto_descricao,
    TO_CHAR(p.created_at, 'DD/MM/YYYY') as produto_data_cadastro
FROM users u
INNER JOIN produtos p ON u.id = p.user_id
INNER JOIN (
    SELECT
        user_id,
        MAX(preco) as max_preco
    FROM produtos
    GROUP BY user_id
) max_produtos ON p.user_id = max_produtos.user_id
               AND p.preco = max_produtos.max_preco
ORDER BY p.preco DESC, u.nome ASC;

-- ======================================================================
-- QUERY C: EXIBIR A QUANTIDADE DE PRODUTOS POR FAIXA DE PREÇO
-- ======================================================================
-- Esta query agrupa os produtos em faixas de preço e mostra quantos produtos
-- existem em cada faixa.

SELECT
    CASE
        WHEN preco < 10.00 THEN 'Até R$ 9,99'
        WHEN preco >= 10.00 AND preco < 50.00 THEN 'R$ 10,00 - R$ 49,99'
        WHEN preco >= 50.00 AND preco < 100.00 THEN 'R$ 50,00 - R$ 99,99'
        WHEN preco >= 100.00 AND preco < 500.00 THEN 'R$ 100,00 - R$ 499,99'
        WHEN preco >= 500.00 AND preco < 1000.00 THEN 'R$ 500,00 - R$ 999,99'
        ELSE 'R$ 1.000,00 ou mais'
    END as faixa_preco,
    COUNT(*) as quantidade_produtos,
    ROUND(AVG(preco), 2) as preco_medio_faixa,
    ROUND(MIN(preco), 2) as preco_minimo,
    ROUND(MAX(preco), 2) as preco_maximo,
    ROUND(SUM(preco), 2) as valor_total_faixa
FROM produtos
GROUP BY
    CASE
        WHEN preco < 10.00 THEN 'Até R$ 9,99'
        WHEN preco >= 10.00 AND preco < 50.00 THEN 'R$ 10,00 - R$ 49,99'
        WHEN preco >= 50.00 AND preco < 100.00 THEN 'R$ 50,00 - R$ 99,99'
        WHEN preco >= 100.00 AND preco < 500.00 THEN 'R$ 100,00 - R$ 499,99'
        WHEN preco >= 500.00 AND preco < 1000.00 THEN 'R$ 500,00 - R$ 999,99'
        ELSE 'R$ 1.000,00 ou mais'
    END,
    CASE
        WHEN preco < 10.00 THEN 1
        WHEN preco >= 10.00 AND preco < 50.00 THEN 2
        WHEN preco >= 50.00 AND preco < 100.00 THEN 3
        WHEN preco >= 100.00 AND preco < 500.00 THEN 4
        WHEN preco >= 500.00 AND preco < 1000.00 THEN 5
        ELSE 6
    END
ORDER BY
    CASE
        WHEN preco < 10.00 THEN 1
        WHEN preco >= 10.00 AND preco < 50.00 THEN 2
        WHEN preco >= 50.00 AND preco < 100.00 THEN 3
        WHEN preco >= 100.00 AND preco < 500.00 THEN 4
        WHEN preco >= 500.00 AND preco < 1000.00 THEN 5
        ELSE 6
    END;

-- ======================================================================
-- QUERIES EXTRAS (BÔNUS)
-- ======================================================================

-- QUERY EXTRA 1: Usuários sem produtos
SELECT
    u.id as usuario_id,
    u.nome as usuario_nome,
    u.email as usuario_email,
    TO_CHAR(u.created_at, 'DD/MM/YYYY') as data_cadastro
FROM users u
LEFT JOIN produtos p ON u.id = p.user_id
WHERE p.id IS NULL
ORDER BY u.created_at DESC;

-- QUERY EXTRA 2: Estatísticas gerais do sistema
SELECT
    COUNT(DISTINCT u.id) as total_usuarios,
    COUNT(p.id) as total_produtos,
    COALESCE(ROUND(AVG(p.preco), 2), 0) as preco_medio_geral,
    COALESCE(ROUND(MIN(p.preco), 2), 0) as produto_mais_barato,
    COALESCE(ROUND(MAX(p.preco), 2), 0) as produto_mais_caro,
    COALESCE(ROUND(SUM(p.preco), 2), 0) as valor_total_produtos,
    COUNT(CASE WHEN p.id IS NOT NULL THEN 1 END) as usuarios_com_produtos,
    COUNT(CASE WHEN p.id IS NULL THEN 1 END) as usuarios_sem_produtos
FROM users u
LEFT JOIN produtos p ON u.id = p.user_id;

-- QUERY EXTRA 3: Ranking de produtos mais caros
SELECT
    p.id as produto_id,
    p.nome as produto_nome,
    p.preco as produto_preco,
    p.descricao as produto_descricao,
    u.nome as usuario_nome,
    u.email as usuario_email,
    TO_CHAR(p.created_at, 'DD/MM/YYYY') as data_cadastro,
    RANK() OVER (ORDER BY p.preco DESC) as ranking_preco
FROM produtos p
INNER JOIN users u ON p.user_id = u.id
ORDER BY p.preco DESC
LIMIT 10;
