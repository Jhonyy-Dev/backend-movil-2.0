<?php

namespace App\Http\Controllers;

use App\Models\TarjetaDigital;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class TarjetaDigitalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tarjetasDigitales = TarjetaDigital::where('usuario_id', $user->id)->get()->map(function ($item) {
            $item->imagen = URL::temporarySignedRoute('tarjeta-digital', now()->addHour(), ['tarjeta' => $item->id]);
            return $item;
        });

        return response()->json($tarjetasDigitales);
    }



}
