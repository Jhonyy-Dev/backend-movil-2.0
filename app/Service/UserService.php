<?php 
namespace App\Service;

use Illuminate\Support\Str;
use App\Models\User;

class UserService
{

    
    public static function generarCodigoUnico(): string
    {
        do {
            $codigo = self::generarCodigoAleatorio();
        } while (User::where('codigo_referido', $codigo)->exists());

        return $codigo;
    }

    public static function generarCodigoAleatorio(): string
    {
        $letras = Str::upper(Str::random(4));
        $numeros = strval(mt_rand(100, 999));

        return str_shuffle($letras . $numeros);
    }

}











