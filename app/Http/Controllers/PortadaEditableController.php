<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PortadaEditable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortadaEditableController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $portadaEditables = PortadaEditable::where('usuario_id', $user->id)->get()->map(function ($item) {
            $item->imagen = url(Storage::url($item->imagen));
            return $item;
        });

        return response()->json($portadaEditables);
    }


}
