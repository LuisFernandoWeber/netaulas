{{-- ============================================================
    resources/views/cliente/enderecos/listar.blade.php
    Listagem de endereços do cliente.
============================================================ --}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Meus Endereços</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f6f9;
        }

        /* ---- NAVBAR CLIENTE ---- */
        .navbar-cliente {
            background-color: #1a237e;
        }

        .navbar-cliente .navbar-brand {
            color: #fff;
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
            color: #fff !important;
        }

        .navbar-cliente .nav-link.active {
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

        /* ---- TABELA ---- */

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

        .badge-cidade {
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
    <nav class="navbar navbar-expand-lg navbar-cliente sticky-top shadow">

        <div class="container-fluid px-4">

            <a class="navbar-brand" href="{{ route('cliente.pagina_principal') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCliente"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCliente">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-shop me-1"></i>Produtos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('cliente.enderecos.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>Meus Endereços
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cart-fill me-1"></i>Carrinho
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bag-check-fill me-1"></i>Meus Pedidos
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


    {{-- CONTEÚDO --}}
    <main class="container-fluid px-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                Meus Endereços
            </h4>

            <a
                href="{{ route('cliente.enderecos.create') }}"
                class="btn btn-primary btn-sm"
            >
                <i class="bi bi-plus-circle-fill me-1"></i>
                Novo Endereço
            </a>

        </div>


        {{-- SUCESSO --}}
        @if(session('sucesso'))

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle-fill me-1"></i>

                {{ session('sucesso') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        <div class="card card-tabela">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Descrição</th>
                                <th>Logradouro</th>
                                <th>Número</th>
                                <th>Bairro</th>
                                <th>Cidade</th>
                                <th>Estado</th>
                                <th class="text-center">Ações</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($enderecos as $endereco)

                                <tr>

                                    <td class="text-muted">
                                        {{ $endereco->id }}
                                    </td>

                                    <td>
                                        {{ $endereco->descricao }}
                                    </td>

                                    <td>
                                        {{ $endereco->logradouro }}
                                    </td>

                                    <td>
                                        {{ $endereco->numero }}
                                    </td>

                                    <td>
                                        {{ $endereco->bairro }}
                                    </td>

                                    <td>
                                        {{ $endereco->cidade->nome }}
                                    </td>

                                    <td>

                                        <span class="badge-cidade">
                                            {{ $endereco->cidade->estado->sigla }}
                                        </span>

                                    </td>

                                    <td class="text-center">

                                        {{-- EDITAR --}}
                                        <a
                                            href="{{ route('cliente.enderecos.editar', $endereco->id) }}"
                                            class="btn btn-outline-primary btn-acao me-1"
                                            title="Editar"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>


                                        {{-- EXCLUIR --}}
                                        <form
                                            action="{{ route('cliente.enderecos.destroy', $endereco->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Excluir o endereço {{ addslashes($endereco->descricao) }}?')"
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

                                    <td
                                        colspan="8"
                                        class="text-center text-muted py-4"
                                    >

                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>

                                        Nenhum endereço encontrado.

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

                    Exibindo
                    {{ $enderecos->firstItem() ?? 0 }}
                    –
                    {{ $enderecos->lastItem() ?? 0 }}

                    de

                    {{ $enderecos->total() }} endereços

                </small>

                {{ $enderecos->withQueryString()->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>