<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    /**
     * Gerar relatório completo com usuários e seus produtos
     * Inclui quantidade total de produtos e média de preço por usuário
     */
    public function relatorioSql()
    {
        try {
            // Query SQL pura para relatório completo
            $relatorio = DB::select("
                SELECT
                    u.id as usuario_id,
                    u.nome as usuario_nome,
                    u.email as usuario_email,
                    u.cpf as usuario_cpf,
                    TO_CHAR(u.created_at, 'DD/MM/YYYY') as usuario_data_cadastro,
                    COUNT(p.id) as total_produtos,
                    COALESCE(ROUND(AVG(p.preco), 2), 0) as media_preco_produtos,
                    COALESCE(ROUND(SUM(p.preco), 2), 0) as valor_total_produtos,
                    COALESCE(MIN(p.preco), 0) as produto_mais_barato,
                    COALESCE(MAX(p.preco), 0) as produto_mais_caro
                FROM users u
                LEFT JOIN produtos p ON u.id = p.user_id
                GROUP BY u.id, u.nome, u.email, u.cpf, u.created_at
                ORDER BY total_produtos DESC, u.nome ASC
            ");

            // Query adicional: Produtos por usuário (detalhado)
            $produtosPorUsuario = DB::select("
                SELECT
                    u.nome as usuario_nome,
                    p.nome as produto_nome,
                    p.preco as produto_preco,
                    p.descricao as produto_descricao,
                    TO_CHAR(p.created_at, 'DD/MM/YYYY') as produto_data_cadastro
                FROM users u
                INNER JOIN produtos p ON u.id = p.user_id
                ORDER BY u.nome ASC, p.preco DESC
            ");

                        // Estatísticas gerais
            $estatisticas = DB::select("
                SELECT
                    (SELECT COUNT(*) FROM users) as total_usuarios,
                    COUNT(p.id) as total_produtos,
                    COALESCE(ROUND(AVG(p.preco), 2), 0) as media_geral_precos,
                    COALESCE(ROUND(SUM(p.preco), 2), 0) as valor_total_geral,
                    (SELECT COUNT(DISTINCT user_id) FROM produtos) as usuarios_com_produtos,
                    (SELECT COUNT(*) FROM users WHERE id NOT IN (SELECT DISTINCT user_id FROM produtos)) as usuarios_sem_produtos
                FROM produtos p
            ");

            return response()->json([
                'success' => true,
                'message' => 'Relatório gerado com sucesso',
                'data' => [
                    'relatorio_usuarios' => $relatorio,
                    'produtos_detalhados' => $produtosPorUsuario,
                    'estatisticas_gerais' => $estatisticas[0] ?? null,
                    'gerado_em' => now()->format('d/m/Y H:i:s')
                ]
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar relatório',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
