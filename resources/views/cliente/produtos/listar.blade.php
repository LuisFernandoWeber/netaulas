{{--
    ============================================================
    cliente/produtos/listar.blade.php
    Vitrine de cursos - estilo YouTube
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-cliente { background-color: #1a237e; }
        .navbar-cliente .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-cliente .nav-link { color: #c5cae9 !important; font-weight: 500; transition: color 0.2s; }
        .navbar-cliente .nav-link:hover, .navbar-cliente .nav-link.active { color: #fff !important; }
        .navbar-cliente .nav-link.active { border-bottom: 2px solid #7986cb; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }
        .badge-carrinho { background-color: #ef5350; color: white; font-size: 0.7rem; padding: 3px 6px; border-radius: 50px; margin-left: 4px; }

        /* ======================================================
           CARD DE CURSO - estilo YouTube
        ====================================================== */
        .curso-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .curso-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(26,35,126,0.13);
            color: inherit;
        }

        /* Thumbnail */
        .curso-thumb {
            position: relative;
            width: 100%;
            padding-top: 56.25%; /* 16:9 */
            overflow: hidden;
            background: #e0e0e0;
        }
        .curso-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .curso-card:hover .curso-thumb img { transform: scale(1.04); }

        /* Sem foto */
        .curso-thumb-vazio {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            color: white;
            font-size: 2.5rem;
        }

        /* Overlay carrinho ao hover */
        .curso-thumb .overlay-carrinho {
            position: absolute;
            inset: 0;
            background: rgba(26,35,126,0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.25s;
        }
        .curso-card:hover .overlay-carrinho { opacity: 1; }
        .btn-add-carrinho {
            background: #fff;
            color: #1a237e;
            border: none;
            border-radius: 50px;
            padding: 10px 22px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, transform 0.15s;
            cursor: pointer;
        }
        .btn-add-carrinho:hover { background: #e8eaf6; transform: scale(1.05); }

        /* Badge categoria */
        .badge-categoria {
            background: #e8eaf6;
            color: #3949ab;
            font-size: 0.72rem;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* Infos do card */
        .curso-info { padding: 12px 14px 14px; }
        .curso-titulo {
            font-weight: 700;
            font-size: 0.95rem;
            color: #1a1a2e;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 6px;
        }
        .curso-valor {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a237e;
        }
        .curso-qtd { font-size: 0.78rem; color: #757575; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-cliente sticky-top shadow">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('cliente.pagina_principal') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCliente">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCliente">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('cliente.produtos.listar') }}">
                            <i class="bi bi-shop me-1"></i>Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cart-fill me-1"></i>Carrinho
                            <span class="badge-carrinho">{{ count(session('carrinho', [])) }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.enderecos.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>Meus Endereços
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bag-check-fill me-1"></i>Minhas Compras
                        </a>
                    </li>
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
        <div class="mb-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-mortarboard-fill me-2 text-primary"></i>Todos os Cursos</h5>
            <p class="text-muted small mb-0">{{ $produtos->total() }} curso{{ $produtos->total() != 1 ? 's' : '' }} disponível{{ $produtos->total() != 1 ? 'is' : '' }}</p>
        </div>

        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- GRID DE CURSOS --}}
        @if($produtos->count() > 0)
            <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5">
                @foreach($produtos as $produto)
                    @php
                        $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                    @endphp
                    <div class="col">
                        <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}" class="curso-card">

                            {{-- THUMBNAIL --}}
                            <div class="curso-thumb">
                                @if($capa)
                                    <img src="{{ asset('storage/' . $capa->caminho) }}" alt="{{ $produto->nome }}">
                                @else
                                    <div class="curso-thumb-vazio">
                                        <i class="bi bi-play-circle-fill"></i>
                                    </div>
                                @endif

                                {{-- Overlay com botão de carrinho --}}
                                <div class="overlay-carrinho">
                                    <form action="{{ route('cliente.carrinho.adicionar', $produto->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-add-carrinho">
                                            <i class="bi bi-cart-plus-fill"></i>
                                            Adicionar
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- INFORMAÇÕES --}}
                            <div class="curso-info">
                                @if($produto->categoria)
                                    <span class="badge-categoria mb-2 d-inline-block">{{ $produto->categoria->nome }}</span>
                                @endif
                                <div class="curso-titulo">{{ $produto->nome }}</div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="curso-valor">R$ {{ number_format($produto->valor, 2, ',', '.') }}</span>
                                    <span class="curso-qtd"><i class="bi bi-people-fill me-1"></i>{{ $produto->quantidade }} vagas</span>
                                </div>
                            </div>

                        </a>
                    </div>
                @endforeach
            </div>

            {{-- PAGINAÇÃO --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $produtos->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-mortarboard fs-1 text-muted d-block mb-3"></i>
                <h6 class="text-muted">Nenhum curso disponível no momento.</h6>
            </div>
        @endif

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>