{{-- ============================================================
    resources/views/admin/categorias_produto/editar.blade.php
    Formulário de edição de categoria de produto.
============================================================ --}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Editar Categoria de Produto</title>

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
            color: #ffffff;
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
            color: #ffffff !important;
        }

        .navbar-admin .nav-link.active {
            color: #ffffff !important;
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

        .card-form {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            max-width: 600px;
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
                aria-controls="navbarAdmin"
                aria-expanded="false"
                aria-label="Abrir menu"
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

        <div class="d-flex align-items-center mb-4 gap-2">
            <a
                href="{{ route('admin.categorias_produto.listar') }}"
                class="btn btn-sm btn-outline-secondary"
                title="Voltar"
            >
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-pencil-fill me-2 text-primary"></i>
                Editar Categoria: <span class="text-primary">{{ $categoriaProduto->nome }}</span>
            </h4>
        </div>

        {{-- ALERTA DE ERRO --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" style="max-width:600px;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card card-form">
            <div class="card-body p-4">

                <form
                    method="POST"
                    action="{{ route('admin.categorias_produto.update', $categoriaProduto->id) }}"
                >
                    @csrf
                    @method('PUT')

                    {{-- NOME DA CATEGORIA --}}
                    <div class="mb-3">
                        <label for="nome" class="form-label fw-semibold">
                            Nome da Categoria <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            class="form-control @error('nome') is-invalid @enderror"
                            value="{{ old('nome', $categoriaProduto->nome) }}"
                            placeholder="Ex: Programação, Design, Marketing..."
                            required
                        >
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CATEGORIA PAI (opcional) --}}
                    <div class="mb-4">
                        <label for="id_categoria_pai" class="form-label fw-semibold">
                            Categoria Pai
                            <span class="text-muted fw-normal">(opcional — preencha apenas se for subcategoria)</span>
                        </label>
                        <select
                            id="id_categoria_pai"
                            name="id_categoria_pai"
                            class="form-select @error('id_categoria_pai') is-invalid @enderror"
                        >
                            <option value="">Categoria Principal (sem pai)</option>

                            @foreach($categorias as $categoria)
                                <option
                                    value="{{ $categoria->id }}"
                                    {{-- old() tem prioridade (após erro de validação),
                                         senão usa o valor atual salvo no banco --}}
                                    {{ old('id_categoria_pai', $categoriaProduto->id_categoria_pai) == $categoria->id ? 'selected' : '' }}
                                >
                                    {{ $categoria->nome }}
                                </option>
                            @endforeach

                        </select>
                        @error('id_categoria_pai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BOTÕES --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="{{ route('admin.categorias_produto.listar') }}"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-x-circle me-1"></i>Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle-fill me-1"></i>Salvar Alterações
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
