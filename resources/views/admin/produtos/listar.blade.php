{{--
    ============================================================
    admin/produtos/listar.blade.php
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-admin { background-color: #1a237e; }
        .navbar-admin .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-admin .nav-link { color: #c5cae9 !important; font-weight: 500; transition: color 0.2s; }
        .navbar-admin .nav-link:hover { color: #fff !important; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }
        .table-hover tbody tr:hover { background-color: #e8eaf6; }
        .badge-sem-foto { background-color: #e0e0e0; color: #616161; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-admin sticky-top shadow">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('admin.admin_pagina') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.usuarios.listar') }}"><i class="bi bi-people-fill me-1"></i>Usuários</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.cidades.listar') }}"><i class="bi bi-geo-alt-fill me-1"></i>Cidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categorias_produto.listar') }}"><i class="bi bi-tags-fill me-1"></i>Categorias</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.produtos.listar') }}"><i class="bi bi-box-seam-fill me-1"></i>Produtos</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><span class="nav-link text-white"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light btn-logout" href="/sair"><i class="bi bi-box-arrow-right me-1"></i>Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-4 py-4">

        {{-- CABEÇALHO --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-box-seam-fill me-2 text-primary"></i>Produtos</h4>
            <a href="{{ route('admin.produtos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Novo Produto
            </a>
        </div>

        {{-- ALERTAS --}}
        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABELA --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px">Capa</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Valor</th>
                            <th>Qtd.</th>
                            <th>Fotos</th>
                            <th style="width: 160px" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produtos as $produto)
                            @php $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first(); @endphp
                            <tr>
                                <td>
                                    @if($capa)
                                        <img
                                            src="{{ asset('storage/' . $capa->caminho) }}"
                                            alt="{{ $produto->nome }}"
                                            class="rounded"
                                            style="width: 48px; height: 48px; object-fit: cover;"
                                        >
                                    @else
                                        <div class="rounded bg-secondary d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                                            <i class="bi bi-image text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $produto->nome }}</span>
                                    <br>
                                    <small class="text-muted">{{ $produto->slug }}</small>
                                </td>
                                <td>{{ $produto->categoria->nome ?? '—' }}</td>
                                <td>R$ {{ number_format($produto->valor, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $produto->quantidade > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $produto->quantidade }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $produto->fotos->count() > 0 ? 'bg-primary' : 'badge-sem-foto' }}">
                                        {{ $produto->fotos->count() }}/5
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.produtos.editar', $produto->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('admin.produtos.destroy', $produto->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Deseja remover o produto {{ addslashes($produto->nome) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum produto cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINAÇÃO --}}
        <div class="mt-3 d-flex justify-content-center">
            {{ $produtos->links() }}
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>