<?php

namespace App\Http\Controllers;

use App\Models\TarjetaDigital;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TarjetaDigitalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tarjetasDigitales = TarjetaDigital::where('usuario_id', $user->id)->get()->map(function ($item) {
            $item->imagen = url(Storage::url($item->imagen));
            return $item;
        });

        return response()->json($tarjetasDigitales);
    }



}
