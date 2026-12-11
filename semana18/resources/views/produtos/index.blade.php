@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded shadow">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Catálogo de Produtos Industriais</h1>
            <p class="text-gray-600">Lista de produtos cadastrados no sistema</p>
        </div>
        <a href="{{ route('produtos.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            <svg class="inline mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Cadastrar Novo Produto
        </a>
    </div>

    @if (session('sucesso'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('sucesso') }}
        </div>
    @endif

    @if ($produtos->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="pl-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoria</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preço</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estoque</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Imagem</th>
                        <th class="pr-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($produtos as $produto)
                        <tr class="hover:bg-gray-50">
                            <td class="pl-6 py-6 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $produto->sku }}</div>
                            </td>
                            <td class="py-6 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $produto->nome }}</div>
                            </td>
                            <td class="py-6 whitespace-nowrap">
                                <div class="text-xs text-gray-500">{{ $produto->categoria?->nome ?? 'Sem categoria' }}</div>
                            </td>
                            <td class="py-6 whitespace-nowrap">
                                <div class="text-sm text-gray-900">R$ {{ number_format($produto->preco, 2, ',', '.') }}</div>
                            </td>
                            <td class="py-6 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $produto->estoque }}</div>
                            </td>
                            <td class="py-6 whitespace-nowrap">
                                @if($produto->imagem)
                                    <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" class="h-6 w-6 rounded">
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="pr-6 py-6 whitespace-nowrap">
                                <a href="{{ route('produtos.edit', $produto) }}" class="text-indigo-600 text-hover hover:text-indigo-900 text-sm font-medium">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $produtos->links() }}
    @else
        <div class="py-12 text-center text-gray-600">
            <svg class="mx-auto mb-4 text-gray-300" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M9 19v-6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v6" />
                <path d="M15 5v6m-6 0v6" />
                <path d="M9 18v-6m3 3V3m3.5 3.5h-7m7-3.5v7" />
            </svg>
            <h2 class="text-xl font-bold text-gray-900 mt-4">Nenhum produto cadastrado</h2>
            <p class="text-gray-500 mt-2">Cadastre seu primeiro produto industrial usando o formulário acima.</p>
            <a href="{{ route('produtos.create') }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                Ir para cadastro
            </a>
        </div>
    @endif
</div>
@endsection