<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{

    public function index()
    {
        $categoria = Categoria::all();

        foreach ($categoria as $cat) {
            if ($cat->imagen) {
                $cat['imagen_ruta'] = asset('storage/' . $cat->imagen);
            } else {
                $cat['imagen_ruta'] = null;
            }
        }

        return response()->json($categoria);
    }

}
