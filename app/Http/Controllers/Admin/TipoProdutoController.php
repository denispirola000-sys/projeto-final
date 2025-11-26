<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoProduto;
use Illuminate\Http\Request;

class TipoProdutoController extends Controller
{

    public function index()
    {
        $tipos = TipoProduto::latest()->paginate(10);
        return view('admin.tipos.index', compact('tipos'));
    }

    public function create()
    {
        return view('admin.tipos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:tipo_produtos',
            'status' => 'required|in:ativo,inativo',
        ]);

        TipoProduto::create($request->all());

        return redirect()->route('admin.tipos.index')
                         ->with('success', 'Tipo de produto cadastrado com sucesso!');
    }

    public function edit(TipoProduto $tipo)
    {
        return view('admin.tipos.edit', compact('tipo'));
    }

    public function update(Request $request, TipoProduto $tipo)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:tipo_produtos,nome,' . $tipo->id,
            'status' => 'required|in:ativo,inativo',
        ]);

        $tipo->update($request->all());

        return redirect()->route('admin.tipos.index')
                         ->with('success', 'Tipo de produto atualizado com sucesso!');
    }

    public function destroy(TipoProduto $tipo)
    {
        if ($tipo->products()->count() > 0) {
            return redirect()->route('admin.tipos.index')
                             ->with('error', 'Não é possível apagar este tipo, pois ele está sendo usado por produtos.');
        }

        $tipo->delete();
        return redirect()->route('admin.tipos.index')
                         ->with('success', 'Tipo de produto excluído com sucesso!');
    }

    public function show(TipoProduto $tipo)
    {
        return redirect()->route('admin.tipos.index');
    }
}
