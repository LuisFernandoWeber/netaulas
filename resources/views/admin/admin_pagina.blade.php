{{--
    ============================================================
    admin_pagina.blade.php
    Página principal do painel de administração.
    ============================================================
--}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NetCurso - Admin</title>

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

        .card-acesso {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.15s, box-shadow 0.15s;
            text-decoration: none;
            color: inherit;
        }

        .card-acesso:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.13);
            color: inherit;
        }

        .card-acesso .icone {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1rem;
        }

        .saudacao {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a237e;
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
                        <a class="nav-link" href="{{ route('admin.categorias_produto.listar') }}">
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


    {{-- CONTEÚDO PRINCIPAL --}}
    <main class="container-fluid px-4 py-4">

        {{-- Saudação --}}
        <div class="mb-4">
            <p class="saudacao">
                Olá, {{ auth()->user()->name }}! 👋
            </p>
            <p class="text-muted mb-0">Bem-vindo ao painel de administração do NetCurso.</p>
        </div>

        {{-- Cards de acesso rápido --}}
        <div class="row g-3">

            {{-- Usuários --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.usuarios.listar') }}" class="card card-acesso d-block p-4">
                    <div class="icone bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Usuários</h6>
                    <p class="text-muted small mb-0">Gerencie os usuários cadastrados na plataforma.</p>
                </a>
            </div>

            {{-- Cidades --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.cidades.listar') }}" class="card card-acesso d-block p-4">
                    <div class="icone bg-success bg-opacity-10 text-success">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Cidades</h6>
                    <p class="text-muted small mb-0">Cadastre e gerencie as cidades de atuação.</p>
                </a>
            </div>

            {{-- Produtos --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="#" class="card card-acesso d-block p-4">
                    <div class="icone bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Produtos</h6>
                    <p class="text-muted small mb-0">Gerencie os cursos disponíveis na loja.</p>
                </a>
            </div>

            {{-- Categorias --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.categorias_produto.listar') }}" class="card card-acesso d-block p-4">
                    <div class="icone bg-info bg-opacity-10 text-info">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Categorias</h6>
                    <p class="text-muted small mb-0">Organize os produtos por categorias e subcategorias.</p>
                </a>
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>