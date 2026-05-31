{{--
    ============================================================
    cliente_pagina.blade.php
    Página principal do painel do cliente.
    ============================================================
--}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NetCurso - Cliente</title>

    {{-- Bootstrap 5 --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        body {
            background-color: #f4f6f9;
        }

        /* ======================================================
           NAVBAR CLIENTE
        ====================================================== */

        .navbar-cliente {
            background-color: #1a237e;
        }

        .navbar-cliente .navbar-brand {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        .navbar-cliente .nav-link {
            color: #c5cae9 !important;
            font-weight: 500;
            transition: color 0.2s;
        }

        .navbar-cliente .nav-link:hover {
            color: #ffffff !important;
        }

        .navbar-cliente .nav-link.active {
            color: #ffffff !important;
            border-bottom: 2px solid #7986cb;
        }

        /* ======================================================
           BOTÃO SAIR
        ====================================================== */

        .btn-logout {
            color: #ef9a9a;
            border-color: #ef9a9a;
        }

        .btn-logout:hover {
            background-color: #ef9a9a;
            color: #1a237e;
        }

        /* ======================================================
           BADGE DO CARRINHO
        ====================================================== */

        .badge-carrinho {
            background-color: #ef5350;
            color: white;
            font-size: 0.7rem;
            padding: 3px 6px;
            border-radius: 50px;
            margin-left: 4px;
        }

    </style>
</head>

<body>

    {{-- ======================================================
        NAVBAR CLIENTE
    ====================================================== --}}
    <nav class="navbar navbar-expand-lg navbar-cliente sticky-top shadow">

        <div class="container-fluid px-4">

            {{-- LOGO --}}
            <a class="navbar-brand" href="{{ route('cliente.pagina_principal') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>


            {{-- MENU MOBILE --}}
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCliente"
                aria-controls="navbarCliente"
                aria-expanded="false"
                aria-label="Abrir menu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>


            {{-- CONTEÚDO DA NAVBAR --}}
            <div class="collapse navbar-collapse" id="navbarCliente">

                {{-- ======================================================
                    LINKS ESQUERDA
                ====================================================== --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    {{-- PRODUTOS --}}
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="bi bi-shop me-1"></i>
                            Produtos
                        </a>
                    </li>

                    {{-- CARRINHO --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">

                            <i class="bi bi-cart-fill me-1"></i>
                            Carrinho

                            {{-- Quantidade no carrinho --}}
                            <span class="badge-carrinho">
                                {{ count(session('carrinho', [])) }}
                            </span>

                        </a>
                    </li>

                    {{-- ENDEREÇOS --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.enderecos.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>
                            Meus Endereços
                        </a>
                    </li>

                    {{-- COMPRAS --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bag-check-fill me-1"></i>
                            Minhas Compras
                        </a>
                    </li>

                </ul>


                {{-- ======================================================
                    LADO DIREITO
                ====================================================== --}}
                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    {{-- NOME DO USUÁRIO --}}
                    <li class="nav-item">

                        <span class="nav-link text-white">
                            <i class="bi bi-person-circle me-1"></i>

                            {{ auth()->user()->name }}
                        </span>

                    </li>


                    {{-- PERFIL --}}
                    <li class="nav-item">

                        <a class="nav-link" href="#">
                            <i class="bi bi-person-lines-fill me-1"></i>
                            Perfil
                        </a>

                    </li>


                    {{-- SAIR --}}
                    <li class="nav-item">

                        <a
                            class="btn btn-sm btn-outline-light btn-logout"
                            href="/sair"
                        >
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Sair
                        </a>

                    </li>

                </ul>

            </div>
        </div>
    </nav>


    {{-- ======================================================
        CONTEÚDO DA PÁGINA
    ====================================================== --}}
    <main class="container-fluid px-4 py-4">

        {{-- Conteúdo futuro aqui --}}

    </main>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>