{{-- ============================================================
    resources/views/cliente/enderecos/editar.blade.php
    Edição de endereços do cliente.
============================================================ --}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Editar Endereço</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f6f9;
        }

        /* ---- NAVBAR ---- */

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

        /* ---- CARD FORM ---- */

        .card-form {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .card-header-custom {
            background-color: #1a237e;
            color: white;
            border-radius: 14px 14px 0 0 !important;
            padding: 16px 20px;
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
    <main class="container py-4">

        <div class="row justify-content-center">

            <div class="col-lg-8">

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


                <div class="card card-form">

                    <div class="card-header card-header-custom">

                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>
                            Editar Endereço
                        </h4>

                    </div>


                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('cliente.enderecos.update', $endereco->id) }}">

                            @csrf
                            @method('PUT')


                            {{-- DESCRIÇÃO --}}
                            <div class="mb-3">

                                <label for="descricao" class="form-label fw-semibold">
                                    Descrição
                                </label>

                                <input
                                    type="text"
                                    id="descricao"
                                    name="descricao"
                                    class="form-control"
                                    value="{{ old('descricao', $endereco->descricao) }}"
                                    required
                                >

                                @error('descricao')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- LOGRADOURO --}}
                            <div class="mb-3">

                                <label for="logradouro" class="form-label fw-semibold">
                                    Logradouro
                                </label>

                                <input
                                    type="text"
                                    id="logradouro"
                                    name="logradouro"
                                    class="form-control"
                                    value="{{ old('logradouro', $endereco->logradouro) }}"
                                    required
                                >

                                @error('logradouro')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- NÚMERO + BAIRRO --}}
                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label for="numero" class="form-label fw-semibold">
                                        Número
                                    </label>

                                    <input
                                        type="text"
                                        id="numero"
                                        name="numero"
                                        class="form-control"
                                        value="{{ old('numero', $endereco->numero) }}"
                                        required
                                    >

                                    @error('numero')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="col-md-8 mb-3">

                                    <label for="bairro" class="form-label fw-semibold">
                                        Bairro
                                    </label>

                                    <input
                                        type="text"
                                        id="bairro"
                                        name="bairro"
                                        class="form-control"
                                        value="{{ old('bairro', $endereco->bairro) }}"
                                        required
                                    >

                                    @error('bairro')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- ESTADO --}}
                            <div class="mb-3">

                                <label for="id_estado" class="form-label fw-semibold">
                                    Estado
                                </label>

                                <select
                                    id="id_estado"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Selecione um estado...
                                    </option>

                                    @foreach($estados as $estado)

                                        <option
                                            value="{{ $estado->id }}"
                                            {{ $endereco->cidade->id_estado == $estado->id ? 'selected' : '' }}
                                        >
                                            {{ $estado->nome }} ({{ $estado->sigla }})
                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            {{-- CIDADE --}}
                            <div class="mb-4">

                                <label for="id_cidade" class="form-label fw-semibold">
                                    Cidade
                                </label>

                                <select
                                    id="id_cidade"
                                    name="id_cidade"
                                    class="form-select"
                                    required
                                >

                                    <option value="{{ $endereco->cidade->id }}">
                                        {{ $endereco->cidade->nome }}
                                    </option>

                                </select>

                                @error('id_cidade')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- BOTÕES --}}
                            <div class="d-flex justify-content-end gap-2">

                                <a
                                    href="{{ route('cliente.enderecos.listar') }}"
                                    class="btn btn-secondary"
                                >
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Salvar Alterações
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const estadoSelect = document.getElementById('id_estado');
        const cidadeSelect = document.getElementById('id_cidade');

        estadoSelect.addEventListener('change', async function () {

            const estadoId = this.value;

            cidadeSelect.innerHTML =
                '<option value="">Carregando cidades...</option>';

            if (!estadoId) {

                cidadeSelect.innerHTML =
                    '<option value="">Primeiro selecione um estado</option>';

                return;
            }

            const response = await fetch(
                `/cliente/buscar-cidades/${estadoId}`
            );

            const cidades = await response.json();

            cidadeSelect.innerHTML =
                '<option value="">Selecione uma cidade...</option>';

            cidades.forEach(cidade => {

                cidadeSelect.innerHTML += `
                    <option value="${cidade.id}">
                        ${cidade.nome}
                    </option>
                `;

            });

        });

    </script>

</body>
</html>