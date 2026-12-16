<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Categoria;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }

    public function create()
    {
        $categories = Categoria::all();
        $plataformes = Plataforma::cases();
        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {
        $dadesValidates = $request->validate([
            'sku'          => 'required|string|max:50|unique:productes,sku',
            'nom'          => 'required|string|max:255',
            'plataforma'   => ['required', Rule::enum(Plataforma::class)],
            'preu_venda'   => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        Producte::create($dadesValidates);

        return redirect()
            ->route('productes.index')
            ->with('success', 'Producte creat correctament.');
    }

}
