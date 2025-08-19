<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FormatService;
use Illuminate\Http\Request;
use App\Services\Validation\UserService;

class UserController extends Controller
{

    public function index(Request $request)
    {
        try{
            $query = User::query();

            if($request->has('nome') && !empty($request->nome)){
                $query->where('nome', 'ILIKE', '%' . $request->nome . '%');
            }

            if($request->has('cpf') && !empty($request->cpf)){
                $query->where('cpf', 'ILIKE', '%' . $request->cpf . '%');
            }

            $users = $query->get();

            // Adicionar campos formatados para exibição
            $users->each(function ($user) {
                $user->created_at_br = $user->created_at_br;
                $user->updated_at_br = $user->updated_at_br;
            });

            if($users->isEmpty()){
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum usuário encontrado',
                    'data' => []
                ], 404);
            }
        }

        catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar usuários',
                'error' => $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuários listados com sucesso',
            'data' => [
                'data' => $users
            ]
        ], 200);

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|min:2|max:255|unique:users,nome',
            'cpf' => 'required|string|unique:users,cpf',
            'email' => 'required|email|max:255|unique:users,email',
            'senha' => 'required|string|min:6|max:100'
        ], UserService::validarCampos());

        try {
            // Validar CPF
            $cpfValidacao = UserService::validarCpf($validated['cpf']);
            if (!$cpfValidacao['valido']) {
                return response()->json([
                    'success' => false,
                    'message' => $cpfValidacao['mensagem']
                ], 422);
            }

            // Validar força da senha
            $senhaValidacao = UserService::validarSenha($validated['senha']);
            if (!$senhaValidacao['valido']) {
                return response()->json([
                    'success' => false,
                    'message' => $senhaValidacao['mensagem']
                ], 422);
            }

            // Criar usuário (senha será criptografada automaticamente pelo Model)
            $user = User::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Usuário criado com sucesso.',
                'data' => $user
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar usuário.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'Usuário encontrado.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar usuário.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nome' => 'required|string|min:2|max:255|unique:users,nome,' . $id,
            'cpf' => 'required|string|unique:users,cpf,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'senha' => 'nullable|string|min:6|max:100'
        ], UserService::validarCampos());

        try {
            $user = User::findOrFail($id);

            // Validar CPF apenas se foi alterado
            if ($validated['cpf'] !== $user->cpf) {
                $cpfValidacao = UserService::validarCpf($validated['cpf']);
                if (!$cpfValidacao['valido']) {
                    return response()->json([
                        'success' => false,
                        'message' => $cpfValidacao['mensagem']
                    ], 422);
                }
            }

            // Validar força da senha apenas se foi fornecida
            if (!empty($validated['senha'])) {
                $senhaValidacao = UserService::validarSenha($validated['senha']);
                if (!$senhaValidacao['valido']) {
                    return response()->json([
                        'success' => false,
                        'message' => $senhaValidacao['mensagem']
                    ], 422);
                }
            }

            // Remove senha dos dados se estiver vazia (senão será criptografada automaticamente)
            if (empty($validated['senha'])) {
                unset($validated['senha']);
            }

            // Atualizar usuário
            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Usuário atualizado com sucesso.',
                'data' => $user->fresh()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar usuário.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuário removido com sucesso.',
                'data' => null
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover usuário.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
