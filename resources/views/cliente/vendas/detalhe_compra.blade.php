{{--
    ============================================================
    cliente/vendas/detalhe_compra.blade.php
    Detalhe de um pedido - semelhante ao detalhes do produto
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-cliente { background-color: #1a237e; }
        .navbar-cliente .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-cliente .nav-link { color: #c5cae9 !important; font-weight: 500; transition: color 0.2s; }
        .navbar-cliente .nav-link:hover { color: #fff !important; }
        .navbar-cliente .nav-link.active { color: #fff !important; border-bottom: 2px solid #7986cb; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }
        .badge-carrinho { background-color: #ef5350; color: white; font-size: 0.7rem; padding: 3px 6px; border-radius: 50px; margin-left: 4px; }

        /* ======================================================
           HERO - foto principal do primeiro produto
        ====================================================== */
        .pedido-hero {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        .pedido-hero-vazio {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }

        /* Miniaturas */
        .thumb-mini {
            width: 80px;
            height: 54px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border-color 0.2s, opacity 0.2s;
            opacity: 0.7;
        }
        .thumb-mini:hover, .thumb-mini.ativa { border-color: #1a237e; opacity: 1; }

        /* Card lateral do pedido */
        .card-pedido {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(26,35,126,0.1);
            position: sticky;
            top: 80px;
        }

        /* Linha de produto no resumo lateral */
        .item-resumo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .item-resumo:last-child { border-bottom: none; }
        .item-resumo-thumb {
            width: 42px; height: 42px;
            object-fit: cover; border-radius: 6px; flex-shrink: 0;
        }
        .item-resumo-vazio {
            width: 42px; height: 42px; border-radius: 6px; flex-shrink: 0;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1rem;
        }

        /* Seção título */
        .secao-titulo { font-size: 1rem; font-weight: 700; color: #1a237e; border-left: 3px solid #1a237e; padding-left: 10px; margin-bottom: 12px; }

        /* Cards dos cursos do pedido */
        .curso-item-card {
            border: 1px solid #e8eaf6;
            border-radius: 10px;
            padding: 14px 16px;
            background: white;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: inherit;
            transition: box-shadow 0.2s, border-color 0.2s;
        }
        .curso-item-card:hover {
            box-shadow: 0 4px 16px rgba(26,35,126,0.1);
            border-color: #7986cb;
            color: inherit;
        }
        .curso-item-thumb {
            width: 72px; height: 48px;
            object-fit: cover; border-radius: 7px; flex-shrink: 0;
        }
        .curso-item-thumb-vazio {
            width: 72px; height: 48px; border-radius: 7px; flex-shrink: 0;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.3rem;
        }

        /* Info entrega */
        .info-entrega {
            background: #f8f9ff;
            border-radius: 10px;
            padding: 14px 16px;
            border-left: 4px solid #3949ab;
        }

        .badge-pedido-num {
            background: #e8eaf6; color: #3949ab;
            font-size: 0.8rem; padding: 4px 12px;
            border-radius: 20px; font-weight: 700;
        }
        .badge-adquirido-lg {
            background: #e8f5e9; color: #2e7d32;
            font-size: 0.82rem; padding: 5px 14px;
            border-radius: 20px; font-weight: 700;
            display: inline-flex; align-items: center; gap: 5px;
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

    <main class="container py-4">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('cliente.vendas.minhas_compras') }}" class="text-decoration-none">Minhas Compras</a>
                </li>
                <li class="breadcrumb-item active">
                    Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                </li>
            </ol>
        </nav>

        @php
            $primeiroProduto = $venda->produtos->first();
            $capaHero = $primeiroProduto?->fotos->firstWhere('capa', true)
                        ?? $primeiroProduto?->fotos->first();

            // Todas as fotos do primeiro produto para o carrossel de miniaturas
            $fotosHero = $primeiroProduto?->fotos ?? collect();
        @endphp

        <div class="row g-4">

            {{-- COLUNA PRINCIPAL --}}
            <div class="col-lg-8">

                {{-- FOTO HERO --}}
                @if($capaHero)
                    <img src="{{ asset('storage/' . $capaHero->caminho) }}"
                         alt="{{ $primeiroProduto->nome }}"
                         class="pedido-hero w-100 mb-3"
                         id="fotoHero">
                @else
                    <div class="pedido-hero-vazio mb-3">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                @endif

                {{-- MINIATURAS (fotos do primeiro produto) --}}
                @if($fotosHero->count() > 1)
                    <div class="d-flex gap-2 mb-4 flex-wrap">
                        @foreach($fotosHero as $foto)
                            <img src="{{ asset('storage/' . $foto->caminho) }}"
                                 alt="{{ $foto->nome }}"
                                 class="thumb-mini {{ $foto->capa ? 'ativa' : '' }}"
                                 onclick="trocarFoto('{{ asset('storage/' . $foto->caminho) }}', this)">
                        @endforeach
                    </div>
                @endif

                {{-- TÍTULO E STATUS --}}
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge-pedido-num">
                        Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="badge-adquirido-lg">
                        <i class="bi bi-check-circle-fill"></i> Compra confirmada
                    </span>
                </div>

                <h4 class="fw-bold mt-2 mb-1">
                    @if($venda->produtos->count() === 1)
                        {{ $primeiroProduto->nome }}
                    @else
                        {{ $venda->produtos->count() }} cursos adquiridos
                    @endif
                </h4>

                <p class="text-muted small mb-4">
                    <i class="bi bi-calendar3 me-1"></i>
                    Comprado em {{ \Carbon\Carbon::parse($venda->created_at)->format('d/m/Y \à\s H:i') }}
                </p>

                {{-- LISTA DE CURSOS DO PEDIDO --}}
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <p class="secao-titulo mb-3">Cursos deste pedido</p>

                    <div class="d-flex flex-column gap-2">
                        @foreach($venda->produtos as $produto)
                            @php
                                $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                            @endphp
                            <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}"
                               class="curso-item-card">

                                @if($capa)
                                    <img src="{{ asset('storage/' . $capa->caminho) }}"
                                         alt="{{ $produto->nome }}"
                                         class="curso-item-thumb">
                                @else
                                    <div class="curso-item-thumb-vazio">
                                        <i class="bi bi-play-circle-fill"></i>
                                    </div>
                                @endif

                                <div class="flex-grow-1">
                                    <div class="fw-semibold" style="font-size: 0.92rem;">{{ $produto->nome }}</div>
                                    @if($produto->categoria)
                                        <div class="text-muted" style="font-size: 0.76rem;">{{ $produto->categoria->nome }}</div>
                                    @endif
                                </div>

                                <div class="text-end flex-shrink-0">
                                    <div class="fw-bold text-primary" style="font-size: 0.92rem;">
                                        R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        {{ $produto->pivot->quantidade }}x
                                    </div>
                                </div>

                                <i class="bi bi-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- ENDEREÇO DE ENTREGA --}}
                <div class="card border-0 shadow-sm p-4">
                    <p class="secao-titulo mb-3">Endereço de entrega</p>
                    <div class="info-entrega">
                        <div class="fw-semibold">{{ $venda->endereco->descricao }}</div>
                        <div class="text-muted small mt-1">
                            {{ $venda->endereco->logradouro }}, {{ $venda->endereco->numero }}
                            — {{ $venda->endereco->bairro }}<br>
                            {{ $venda->endereco->cidade->nome }} / {{ $venda->endereco->cidade->estado->sigla }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- COLUNA LATERAL - RESUMO DO PEDIDO --}}
            <div class="col-lg-4">
                <div class="card card-pedido p-4">

                    <h6 class="fw-bold mb-3">Resumo do Pedido</h6>

                    {{-- Miniaturas dos produtos --}}
                    <div class="mb-3">
                        @foreach($venda->produtos as $produto)
                            @php
                                $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                            @endphp
                            <div class="item-resumo">
                                @if($capa)
                                    <img src="{{ asset('storage/' . $capa->caminho) }}"
                                         alt="{{ $produto->nome }}"
                                         class="item-resumo-thumb">
                                @else
                                    <div class="item-resumo-vazio">
                                        <i class="bi bi-play-circle-fill"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-truncate" style="font-size: 0.82rem;">
                                        {{ $produto->nome }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        {{ $produto->pivot->quantidade }}x
                                    </div>
                                </div>
                                <div class="fw-bold text-primary" style="font-size: 0.82rem; flex-shrink: 0;">
                                    R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span>Itens ({{ $venda->produtos->sum('pivot.quantidade') }})</span>
                        <span>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span>Total pago</span>
                        <span class="text-primary fs-5">R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('cliente.vendas.minhas_compras') }}"
                       class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-arrow-left me-1"></i>Voltar às Compras
                    </a>

                    <a href="{{ route('cliente.produtos.listar') }}"
                       class="btn btn-primary w-100">
                        <i class="bi bi-shop me-1"></i>Ver mais cursos
                    </a>

                </div>
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function trocarFoto(src, el) {
            document.getElementById('fotoHero').src = src;
            document.querySelectorAll('.thumb-mini').forEach(t => t.classList.remove('ativa'));
            el.classList.add('ativa');
        }
    </script>
</body>
</html>