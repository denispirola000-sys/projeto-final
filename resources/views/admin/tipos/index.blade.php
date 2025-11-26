@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tipos de Produto</h1>
        <a href="{{ route('admin.tipos.create') }}" class="btn btn-primary">Adicionar Novo Tipo</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tipos as $tipo)
                <tr>
                    <td>{{ $tipo->nome }}</td>
                    <td>{{ ucfirst($tipo->status) }}</td>
                    <td>
                        <a href="{{ route('admin.tipos.edit', $tipo->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('admin.tipos.destroy', $tipo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza? Apagar um tipo pode causar erros se ele estiver em uso.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Apagar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Nenhum tipo de produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $tipos->links() }}
@endsection
