@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalhes: {{ $product->nome }}</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Voltar à Lista</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    @if ($product->imagem_url)
                        <img src="{{ $product->imagem_url }}" alt="{{ $product->nome }}" class="img-fluid rounded shadow-sm">
                    @else
                        <div class="img-fluid rounded bg-light d-flex align-items-center justify-content-center"
                            style="height: 250px; color: #6c757d; border: 1px dashed #ccc;">
                            <span>Sem Imagem</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h5 class="card-title" style="font-size: 1.5rem;">{{ $product->nome }}</h5>
                    <h6 class="card-subtitle mb-3 text-muted">

                        Tipo: {{ $product->tipoProduto->nome ?? 'Sem tipo definido' }}
                    </h6>
                    <hr>

                    <p><strong>Descrição:</strong><br> {{ $product->descricao ?? 'N/A' }}</p>
                    <p><strong>Preço de Compra:</strong> R$ {{ number_format($product->preco_compra, 2, ',', '.') }}</p>
                    <p><strong>Preço de Venda:</strong> R$ {{ number_format($product->preco_venda, 2, ',', '.') }}</p>
                    <p><strong>Estoque:</strong> {{ $product->estoque }} unidades</p>
                    <p><strong>Status:</strong>
                        <span class="badge {{ $product->status == 'ativo' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </p>
                    <p><strong>Data de Validade:</strong>
                        {{ $product->data_validade ? date('d/m/Y', strtotime($product->data_validade)) : 'N/A' }}</p>
                </div>
            </div>
            <hr>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">Editar Produto</a>
        </div>
    </div>
@endsection
