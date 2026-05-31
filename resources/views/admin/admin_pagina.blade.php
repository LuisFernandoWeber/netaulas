{{--
    ============================================================
    admin_pagina.blade.php
    Página principal do painel de administração GERADA PELA IA.

    Esta view usa Bootstrap 5 via CDN (não precisa instalar nada).
    Futuramente, a navbar pode ser movida para um arquivo de layout
    separado (ex: layouts/admin.blade.php) para ser reutilizada
    em todas as páginas de admin sem repetir código.
    ============================================================
--}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NetCurso - Admin</title>

    {{-- Bootstrap 5 via CDN (estilo) --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons via CDN (ícones usados na navbar) --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        /* Fundo levemente cinza para o corpo da página */
        body {
            background-color: #f4f6f9;
        }

        /* Cor de fundo da navbar: azul-marinho escuro */
        .navbar-admin {
            background-color: #1a237e;
        }

        /* Nome do projeto (NetCurso) na navbar */
        .navbar-admin .navbar-brand {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        /* Cor padrão dos links da navbar */
        .navbar-admin .nav-link {
            color: #c5cae9 !important; /* azul claro */
            font-weight: 500;
            transition: color 0.2s;
        }

        /* Cor dos links ao passar o mouse por cima */
        .navbar-admin .nav-link:hover {
            color: #ffffff !important;
        }

        /* Destaque visual no link da página atual */
        .navbar-admin .nav-link.active {
            color: #ffffff !important;
            border-bottom: 2px solid #7986cb;
        }

        /* Botão de sair com cor avermelhada discreta */
        .btn-logout {
            color: #ef9a9a;
            border-color: #ef9a9a;
        }

        .btn-logout:hover {
            background-color: #ef9a9a;
            color: #1a237e;
        }
    </style>
</head>

<body>

    {{-- ======================================================
        NAVBAR (barra de navegação superior)
        sticky-top = fica fixo no topo mesmo ao rolar a página
        navbar-expand-lg = em telas grandes fica horizontal;
                           em telas pequenas vira um menu hambúrguer
    ====================================================== --}}
    <nav class="navbar navbar-expand-lg navbar-admin sticky-top shadow">
        <div class="container-fluid px-4">

            {{-- BRAND: clicando no nome sempre volta para a página inicial do admin --}}
            <a class="navbar-brand" href="{{ route('admin.admin_pagina') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>

            {{-- Botão hambúrguer: aparece somente em telas pequenas (mobile/tablet) --}}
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

            {{-- MENU COLAPSÁVEL: some em mobile e abre com o botão hambúrguer --}}
            <div class="collapse navbar-collapse" id="navbarAdmin">

                {{-- Links principais (lado esquerdo da navbar) --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    {{-- Link: Usuários
                         Quando criar a rota, troque href="#" por href="{{ route('admin.usuarios.index') }}"
                         Para marcar como ativo automaticamente:
                         class="nav-link {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}"
                    --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.usuarios.listar') }}">
                            <i class="bi bi-people-fill me-1"></i>Usuários
                        </a>
                    </li>

                    {{-- Link: Cidades --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.cidades.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>Cidades
                        </a>
                    </li>

                    {{-- Link: Produtos --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-box-seam-fill me-1"></i>Produtos
                        </a>
                    </li>

                </ul>

                {{-- Lado direito: nome do admin logado + botão sair --}}
                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    {{-- Exibe o nome do usuário autenticado no momento --}}
                    <li class="nav-item">
                        <span class="nav-link text-white">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}
                        </span>
                    </li>

                    {{-- Botão sair: aponta para a rota temporária /sair do web.php
                         Depois você pode trocar por um form POST para route('logout') --}}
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


    {{-- ======================================================
        CONTEÚDO PRINCIPAL
        Tudo que for específico de cada página entra aqui.
        Por enquanto deixado vazio conforme solicitado.
    ====================================================== --}}
    <main class="container-fluid px-4 py-4">

        {{-- conteúdo futuro aqui --}}

    </main>


    {{-- Bootstrap 5 JS: necessário para o menu hambúrguer funcionar --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>