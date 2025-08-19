<?php

namespace App\Services\Validation;

class ProductService
{
        /**
     * Mensagens de validação customizadas para produtos
     */
    public static function validarCampos()
    {
        return [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto válido.',
            'nome.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',

            'preco.required' => 'O campo preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número válido.',
            'preco.min' => 'O preço deve ser maior que zero.',
            'preco.max' => 'O preço não pode ser superior a R$ 999.999,99.',

            'descricao.string' => 'A descrição deve ser um texto válido.',
            'descricao.max' => 'A descrição não pode ter mais de 1000 caracteres.',
        ];
    }

    /**
     * Formata o preço para exibição (com R$)
     */
    public static function formatarPreco($preco)
    {
        return 'R$ ' . number_format($preco, 2, ',', '.');
    }

    /**
     * Remove formatação do preço (remove R$, pontos e vírgulas)
     */
    public static function limparPreco($precoFormatado)
    {
        // Remove R$, espaços, pontos e substitui vírgula por ponto
        $preco = str_replace(['R$', ' ', '.'], '', $precoFormatado);
        $preco = str_replace(',', '.', $preco);

        return (float) $preco;
    }
}
