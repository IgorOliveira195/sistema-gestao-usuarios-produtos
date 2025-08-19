<?php

namespace App\Services;

class FormatService
{
   /**
     * Aplica máscara no CPF
     */
    public static function formatarCpf($cpf)
    {
        $cpf = preg_replace('/\D/', '', $cpf);
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
    }

}
