<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\Validation\ProductService;

class ProductController extends Controller
{
        /**
     * Listar produtos do usuário logado com filtros opcionais
     */
    public function index(Request $request)
    {
        try {
            // Buscar apenas produtos do usuário logado
            $query = Product::with('user')->where('user_id', $request->user()->id);

            // Filtrar por nome do produto se fornecido
            if ($request->has('nome') && !empty($request->nome)) {
                $query->where('nome', 'ILIKE', '%' . $request->nome . '%');
            }

            // Ordenar por data de criação (mais recentes primeiro)
            $query->orderBy('created_at', 'desc');

            $produtos = $query->get();

            // Adicionar campos formatados para exibição
            $produtos->each(function ($produto) {
                $produto->created_at_br = $produto->created_at_br;
                $produto->updated_at_br = $produto->updated_at_br;
            });

            return response()->json([
                'success' => true,
                'data' => $produtos
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar produtos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar um novo produto para o usuário logado
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|min:2|max:255',
            'preco' => 'required|numeric|min:0.01|max:999999.99',
            'descricao' => 'nullable|string|max:1000'
        ], ProductService::validarCampos());

        try {
            // Associar automaticamente ao usuário logado
            $validated['user_id'] = $request->user()->id;

            $produto = Product::create($validated);
            $produto->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Produto criado com sucesso.',
                'data' => $produto
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar produto.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir um produto específico do usuário logado
     */
    public function show(Request $request, $id)
    {
        try {
            $produto = Product::with('user')
                ->where('user_id', $request->user()->id)
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $produto
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado.',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Atualizar um produto do usuário logado
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nome' => 'required|string|min:2|max:255',
            'preco' => 'required|numeric|min:0.01|max:999999.99',
            'descricao' => 'nullable|string|max:1000'
        ], ProductService::validarCampos());

        try {
            $produto = Product::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $produto->update($validated);
            $produto->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Produto atualizado com sucesso.',
                'data' => $produto->fresh()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar produto.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Excluir um produto do usuário logado
     */
    public function destroy(Request $request, $id)
    {
        try {
            $produto = Product::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $produto->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produto excluído com sucesso.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir produto.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar produtos de um usuário específico
     */
    public function produtosPorUsuario($userId)
    {
        try {
            $user = User::findOrFail($userId);
            $produtos = $user->produtos()->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'produtos' => $produtos
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar produtos do usuário.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
