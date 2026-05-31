{{-- ============================================================
    resources/views/admin/categorias_produto/listar.blade.php
    Listagem de categorias de produtos — painel administrador.
============================================================ --}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Categorias de Produtos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar-admin {
            background-color: #1a237e;
        }

        .navbar-admin .navbar-brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        .navbar-admin .nav-link {
            color: #c5cae9 !important;
            font-weight: 500;
            transition: color 0.2s;
        }

        .navbar-admin .nav-link:hover {
            color: #fff !important;
        }

        .navbar-admin .nav-link.active {
            color: #fff !important;
            border-bottom: 2px solid #7986cb;
        }

        .btn-logout {
            color: #ef9a9a;
            border-color: #ef9a9a;
        }

        .btn-logout:hover {
            background-color: #ef9a9a;
            color: #1a237e;
        }

        .card-tabela {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .table thead th {
            background-color: #1a237e;
            color: #fff;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f0f2ff;
        }

        .table tbody tr:hover {
            background-color: #e8eaf6;
        }

        .table tbody td {
            font-size: 0.88rem;
            vertical-align: middle;
        }

        .btn-acao {
            padding: 3px 7px;
            font-size: 0.82rem;
        }

        .badge-pai {
            background-color: #e8eaf6;
            color: #1a237e;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-admin sticky-top shadow">
        <div class="container-fluid px-4">

            <a class="navbar-brand" href="{{ route('admin.admin_pagina') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarAdmin"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.usuarios.listar') }}">
                            <i class="bi bi-people-fill me-1"></i>Usuários
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.cidades.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>Cidades
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-box-seam-fill me-1"></i>Produtos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.categorias_produto.listar') }}">
                            <i class="bi bi-diagram-3-fill me-1"></i>Categorias Produtos
                        </a>
                    </li>

                </ul>

                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    <li class="nav-item">
                        <span class="nav-link text-white">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-light btn-logout" href="/sair">
                            <i class="bi bi-box-arrow-right me-1"></i>Sair
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    {{-- FIM DA NAVBAR --}}


    {{-- CONTEÚDO --}}
    <main class="container-fluid px-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-diagram-3-fill me-2 text-primary"></i>
                Categorias de Produtos
            </h4>

            <a
                href="{{ route('admin.categorias_produto.create') }}"
                class="btn btn-primary btn-sm"
            >
                <i class="bi bi-plus-circle-fill me-1"></i>Nova Categoria
            </a>

        </div>

        {{-- ALERTA SUCESSO --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-1"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ALERTA ERRO --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card card-tabela">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Categoria</th>
                                <th>Categoria Pai</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($categorias as $categoria)

                                <tr>

                                    <td class="text-muted">{{ $categoria->id }}</td>

                                    <td>{{ $categoria->nome }}</td>

                                    <td>
                                        @if($categoria->categoriaPai)
                                            <span class="badge-pai">
                                                {{ $categoria->categoriaPai->nome }}
                                            </span>
                                        @else
                                            <span class="text-muted">Categoria Principal</span>
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        {{-- EDITAR --}}
                                        <a
                                            href="{{ route('admin.categorias_produto.edit', $categoria->id) }}"
                                            class="btn btn-outline-primary btn-acao me-1"
                                            title="Editar"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        {{-- EXCLUIR --}}
                                        <form
                                            action="{{ route('admin.categorias_produto.destroy', $categoria->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Excluir a categoria {{ addslashes($categoria->nome) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-outline-danger btn-acao"
                                                title="Excluir"
                                            >
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                        Nenhuma categoria encontrada.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>
            </div>

            {{-- PAGINAÇÃO --}}
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-2">

                <small class="text-muted">
                    Exibindo {{ $categorias->firstItem() ?? 0 }} – {{ $categorias->lastItem() ?? 0 }}
                    de {{ $categorias->total() }} categorias
                </small>

                {{ $categorias->withQueryString()->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
