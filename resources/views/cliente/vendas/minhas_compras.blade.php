{{--
    ============================================================
    cliente/vendas/minhas_compras.blade.php
    Histórico de compras do cliente - estilo vitrine de produtos
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Minhas Compras</title>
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
           FILTROS DE PERÍODO
        ====================================================== */
        .filtro-btn {
            border: 2px solid #dee2e6;
            border-radius: 50px;
            padding: 5px 18px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
            background: white;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .filtro-btn:hover { border-color: #7986cb; color: #1a237e; background: #f0f2ff; }
        .filtro-btn.ativo { border-color: #1a237e; background: #1a237e; color: white; }

        /* ======================================================
           CARD DE COMPRA - baseado no card de produto
        ====================================================== */
        .compra-card {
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
        .compra-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(26,35,126,0.13);
            color: inherit;
        }

        /* Thumbnail */
        .compra-thumb {
            position: relative;
            width: 100%;
            padding-top: 56.25%; /* 16:9 */
            overflow: hidden;
            background: #e0e0e0;
        }
        .compra-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .compra-card:hover .compra-thumb img { transform: scale(1.04); }

        /* Sem foto */
        .compra-thumb-vazio {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            color: white;
            font-size: 2.5rem;
        }

        /* Badge "adquirido" */
        .badge-adquirido {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(67, 160, 71, 0.92);
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 4px;
            backdrop-filter: blur(4px);
        }

        /* Múltiplos cursos no mesmo pedido */
        .thumb-stack {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: rgba(26,35,126,0.85);
            color: white;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 50px;
            backdrop-filter: blur(4px);
        }

        /* Infos do card */
        .compra-info { padding: 12px 14px 14px; }
        .compra-titulo {
            font-weight: 700;
            font-size: 0.92rem;
            color: #1a1a2e;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 6px;
        }
        .compra-data { font-size: 0.76rem; color: #757575; }
        .compra-valor { font-size: 1rem; font-weight: 700; color: #1a237e; }
        .badge-pedido-num {
            background: #e8eaf6;
            color: #3949ab;
            font-size: 0.68rem;
            padding: 2px 7px;
            border-radius: 20px;
            font-weight: 700;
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCliente">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCliente">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.produtos.listar') }}">
                            <i class="bi bi-shop me-1"></i>Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.carrinho.index') }}">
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
                        <a class="nav-link active" href="{{ route('cliente.vendas.minhas_compras') }}">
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
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-bag-check-fill me-2 text-primary"></i>Minhas Compras
                </h5>
                <p class="text-muted small mb-0">
                    {{ $vendas->total() }} pedido{{ $vendas->total() != 1 ? 's' : '' }} encontrado{{ $vendas->total() != 1 ? 's' : '' }}
                </p>
            </div>

            {{-- FILTROS DE PERÍODO --}}
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small fw-semibold me-1">Filtrar por:</span>

                <a href="{{ route('cliente.vendas.minhas_compras') }}"
                   class="filtro-btn {{ is_null($periodo) ? 'ativo' : '' }}">
                    Todas
                </a>
                <a href="{{ route('cliente.vendas.minhas_compras', ['periodo' => 7]) }}"
                   class="filtro-btn {{ $periodo == 7 ? 'ativo' : '' }}">
                    Últimos 7 dias
                </a>
                <a href="{{ route('cliente.vendas.minhas_compras', ['periodo' => 30]) }}"
                   class="filtro-btn {{ $periodo == 30 ? 'ativo' : '' }}">
                    Últimos 30 dias
                </a>
                <a href="{{ route('cliente.vendas.minhas_compras', ['periodo' => 90]) }}"
                   class="filtro-btn {{ $periodo == 90 ? 'ativo' : '' }}">
                    Últimos 90 dias
                </a>
                <a href="{{ route('cliente.vendas.minhas_compras', ['periodo' => 365]) }}"
                   class="filtro-btn {{ $periodo == 365 ? 'ativo' : '' }}">
                    Último ano
                </a>
            </div>
        </div>

        {{-- GRID DE COMPRAS --}}
        @if($vendas->count() > 0)
            <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5">
                @foreach($vendas as $venda)
                    @php
                        // Usa a capa do primeiro produto do pedido como thumbnail
                        $primeiroProduto = $venda->produtos->first();
                        $capa = $primeiroProduto?->fotos->first();
                        $totalCursos = $venda->produtos->count();
                    @endphp

                    <div class="col">
                        <a href="{{ route('cliente.vendas.detalhe_compra', $venda->id) }}" class="compra-card">

                            {{-- THUMBNAIL --}}
                            <div class="compra-thumb">
                                @if($capa)
                                    <img src="{{ asset('storage/' . $capa->caminho) }}"
                                         alt="{{ $primeiroProduto->nome }}">
                                @else
                                    <div class="compra-thumb-vazio">
                                        <i class="bi bi-bag-check-fill"></i>
                                    </div>
                                @endif

                                {{-- Badge adquirido --}}
                                <span class="badge-adquirido">
                                    <i class="bi bi-check-circle-fill"></i> Adquirido
                                </span>

                                {{-- Se pedido tem mais de 1 curso --}}
                                @if($totalCursos > 1)
                                    <span class="thumb-stack">
                                        +{{ $totalCursos - 1 }} curso{{ $totalCursos - 1 != 1 ? 's' : '' }}
                                    </span>
                                @endif
                            </div>

                            {{-- INFORMAÇÕES --}}
                            <div class="compra-info">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge-pedido-num">
                                        Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="compra-data">
                                        {{ \Carbon\Carbon::parse($venda->created_at)->format('d/m/Y') }}
                                    </span>
                                </div>

                                {{-- Nome do primeiro produto (ou "N cursos" se múltiplos) --}}
                                <div class="compra-titulo">
                                    @if($totalCursos === 1)
                                        {{ $primeiroProduto->nome }}
                                    @else
                                        {{ $totalCursos }} cursos adquiridos
                                    @endif
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="compra-valor">
                                        R$ {{ number_format($venda->valor_total, 2, ',', '.') }}
                                    </span>
                                    <span class="compra-data">
                                        <i class="bi bi-mortarboard-fill me-1"></i>
                                        {{ $totalCursos }} item{{ $totalCursos != 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>

                        </a>
                    </div>
                @endforeach
            </div>

            {{-- PAGINAÇÃO --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $vendas->links() }}
            </div>

        @else
            {{-- ESTADO VAZIO --}}
            <div class="text-center py-5">
                <i class="bi bi-bag-x fs-1 text-muted d-block mb-3"></i>
                @if($periodo)
                    <h6 class="text-muted">Nenhuma compra encontrada nos últimos {{ $periodo }} dias.</h6>
                    <a href="{{ route('cliente.vendas.minhas_compras') }}" class="btn btn-outline-primary btn-sm mt-2">
                        Ver todas as compras
                    </a>
                @else
                    <h6 class="text-muted">Você ainda não realizou nenhuma compra.</h6>
                    <a href="{{ route('cliente.produtos.listar') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="bi bi-shop me-1"></i>Ver cursos disponíveis
                    </a>
                @endif
            </div>
        @endif

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>