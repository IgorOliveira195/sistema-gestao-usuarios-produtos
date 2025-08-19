<?php

namespace App\Services\Validation;

use App\Models\User;
use App\Services\FormatService;


class UserService
{
    /**
     * Valida CPF (formato e matemática)
     * @return array ['valido' => bool, 'mensagem' => string]
     */
    public static function validarCpf($cpf)
    {
        $cpfFormatado = FormatService::formatarCpf($cpf);

        if (!preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpfFormatado)) {
            return ['valido' => false, 'mensagem' => 'CPF informado não é válido'];
        }

        $cpfNumeros = preg_replace('/\D/', '', $cpfFormatado);

        // Verifica se todos os dígitos são iguais
        if (preg_match('/(\d)\1{10}/', $cpfNumeros)) {
            return ['valido' => false, 'mensagem' => 'CPF informado não é válido'];
        }

        // Calcula o primeiro dígito verificador
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += $cpfNumeros[$i] * (10 - $i);
        }
        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : 11 - $resto;

        if ($cpfNumeros[9] != $digito1) {
            return ['valido' => false, 'mensagem' => 'CPF informado não é válido'];
        }

        // Calcula o segundo dígito verificador
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += $cpfNumeros[$i] * (11 - $i);
        }
        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : 11 - $resto;

        if ($cpfNumeros[10] != $digito2) {
            return ['valido' => false, 'mensagem' => 'CPF informado não é válido'];
        }

        return ['valido' => true, 'mensagem' => ''];
    }

    /**
     * Valida força da senha
     * @return array ['valido' => bool, 'mensagem' => string]
     */
    public static function validarSenha($senha)
    {
        $valida = strlen($senha) >= 6 &&
                  preg_match('/[A-Z]/', $senha) &&
                  preg_match('/[a-z]/', $senha) &&
                  preg_match('/[0-9]/', $senha) &&
                  preg_match('/[^A-Za-z0-9]/', $senha);

        if (!$valida) {
            return [
                'valido' => false,
                'mensagem' => 'A senha deve ter pelo menos 6 caracteres, incluindo: 1 letra maiúscula, 1 minúscula, 1 número e 1 caractere especial.'
            ];
        }

        return ['valido' => true, 'mensagem' => ''];
    }

    /**
     * Mensagens de validação customizadas
     */
    public static function validarCampos()
    {
        return [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'nome.unique' => 'Este nome já está sendo usado por outro usuário.',
            'cpf.required' => 'O campo CPF é obrigatório.',
            'cpf.unique' => 'Este CPF já está sendo usado por outro usuário.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'O e-mail informado não é válido.',
            'email.max' => 'O e-mail não pode ter mais de 255 caracteres.',
            'email.unique' => 'Este e-mail já está sendo usado por outro usuário.',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'senha.max' => 'A senha não pode ter mais de 100 caracteres.'
        ];
    }


}
