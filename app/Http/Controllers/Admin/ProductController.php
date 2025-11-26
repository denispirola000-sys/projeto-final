<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TipoProduto;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('tipoProduto')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $tipos = TipoProduto::where('status', 'ativo')->orderBy('nome')->get();
        return view('admin.products.create', compact('tipos'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'tipo_produto_id' => 'required|integer|exists:tipo_produtos,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco_compra' => 'required|numeric|min:0',
            'preco_venda' => 'required|numeric|min:0',
            'estoque' => 'required|integer|min:0',
            'imagem_url' => 'nullable|string|max:255',
            'status' => 'required|in:ativo,inativo',
            'data_validade' => 'nullable|date',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produto cadastrado com sucesso!');
    }

    public function show(Product $product)
    {
        $product->load('tipoProduto');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $tipos = TipoProduto::where('status', 'ativo')->orderBy('nome')->get();
        return view('admin.products.edit', compact('product', 'tipos'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'tipo_produto_id' => 'required|integer|exists:tipo_produtos,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco_compra' => 'required|numeric|min:0',
            'preco_venda' => 'required|numeric|min:0',
            'estoque' => 'required|integer|min:0',
            'imagem_url' => 'nullable|string|max:255',
            'status' => 'required|in:ativo,inativo',
            'data_validade' => 'nullable|date',
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
                         ->with('success', 'Produto excluído com sucesso!');
    }
}
