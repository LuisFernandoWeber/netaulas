{{--
    ============================================================
    cliente/vendas/sucesso.blade.php
    Confirmação de compra realizada com sucesso
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Compra Realizada!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-cliente { background-color: #1a237e; }
        .navbar-cliente .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-cliente .nav-link { color: #c5cae9 !important; font-weight: 500; transition: color 0.2s; }
        .navbar-cliente .nav-link:hover { color: #fff !important; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }
        .badge-carrinho { background-color: #ef5350; color: white; font-size: 0.7rem; padding: 3px 6px; border-radius: 50px; margin-left: 4px; }

        /* ======================================================
           ÍCONE ANIMADO DE SUCESSO
        ====================================================== */
        .success-circle {
            width: 100px; height: 100px; border-radius: 50%;
            background: linear-gradient(135deg, #43a047, #66bb6a);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 32px rgba(67,160,71,0.3);
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        @keyframes popIn {
            0%   { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* ======================================================
           CARD PRINCIPAL
        ====================================================== */
        .card-sucesso {
            border: none; border-radius: 16px;
            box-shadow: 0 8px 40px rgba(26,35,126,0.1);
            max-width: 640px; margin: 0 auto;
        }

        /* ======================================================
           ITENS DO PEDIDO
        ====================================================== */
        .item-linha {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .item-linha:last-child { border-bottom: none; }
        .produto-thumb {
            width: 52px; height: 52px; object-fit: cover;
            border-radius: 8px; flex-shrink: 0;
        }
        .produto-thumb-vazio {
            width: 52px; height: 52px; border-radius: 8px; flex-shrink: 0;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.3rem;
        }

        /* ======================================================
           BOTÃO VOLTAR
        ====================================================== */
        .btn-home {
            background: #1a237e; color: white; border: none;
            border-radius: 10px; padding: 13px 32px;
            font-size: 1rem; font-weight: 600;
            transition: background 0.2s, transform 0.15s;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: 8px;
        }
        .btn-home:hover { background: #283593; color: white; transform: translateY(-1px); }

        .badge-pedido {
            background: #e8eaf6; color: #3949ab;
            font-size: 0.8rem; padding: 4px 12px;
            border-radius: 20px; font-weight: 600;
        }
        .info-entrega {
            background: #f8f9ff; border-radius: 10px;
            padding: 14px 16px; border-left: 4px solid #3949ab;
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
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><span class="nav-link text-white"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light btn-logout" href="/sair"><i class="bi bi-box-arrow-right me-1"></i>Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <div class="card-sucesso">
            <div class="p-5 text-center">

                {{-- ÍCONE ANIMADO --}}
                <div class="success-circle">
                    <i class="bi bi-check-lg text-white" style="font-size: 3rem;"></i>
                </div>

                <h4 class="fw-bold mb-2">Compra realizada com sucesso!</h4>
                <p class="text-muted mb-3">
                    Obrigado pela sua compra, <strong>{{ auth()->user()->name }}</strong>!
                </p>

                <span class="badge-pedido">
                    Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                </span>

            </div>

            <hr class="m-0">

            {{-- ITENS COMPRADOS --}}
            <div class="px-5 py-4">
                <p class="fw-semibold mb-3"><i class="bi bi-bag-fill me-2 text-primary"></i>Itens adquiridos</p>

                @foreach($venda->produtos as $produto)
                    @php
                        $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                    @endphp
                    <div class="item-linha">
                        @if($capa)
                            <img src="{{ asset('storage/' . $capa->caminho) }}"
                                 alt="{{ $produto->nome }}"
                                 class="produto-thumb">
                        @else
                            <div class="produto-thumb-vazio">
                                <i class="bi bi-play-circle-fill"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $produto->nome }}</div>
                            <div class="text-muted small">
                                {{ $produto->pivot->quantidade }}x
                                R$ {{ number_format($produto->pivot->subtotal / $produto->pivot->quantidade, 2, ',', '.') }}
                            </div>
                        </div>
                        <div class="fw-bold text-primary">
                            R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                {{-- TOTAL --}}
                <div class="d-flex justify-content-between fw-bold mt-3 pt-2 border-top">
                    <span>Total pago</span>
                    <span class="text-primary fs-5">R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
                </div>
            </div>

            <hr class="m-0">

            {{-- ENDEREÇO DE ENTREGA --}}
            <div class="px-5 py-4">
                <p class="fw-semibold mb-2"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>Endereço de entrega</p>
                <div class="info-entrega">
                    <div class="fw-semibold">{{ $venda->endereco->descricao }}</div>
                    <div class="text-muted small mt-1">
                        {{ $venda->endereco->logradouro }}, {{ $venda->endereco->numero }}
                        — {{ $venda->endereco->bairro }}<br>
                        {{ $venda->endereco->cidade->nome }} / {{ $venda->endereco->cidade->estado->sigla }}
                    </div>
                </div>
            </div>

            {{-- BOTÃO VOLTAR --}}
            <div class="px-5 pb-5 text-center">
                <a href="{{ route('cliente.pagina_principal') }}" class="btn-home">
                    <i class="bi bi-house-fill"></i>Voltar à Página Inicial
                </a>
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>