{{--
    ============================================================
    cliente/carrinho/index.blade.php
    Carrinho de compras
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Carrinho</title>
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

        .produto-thumb {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        .produto-thumb-vazio {
            width: 72px;
            height: 72px;
            border-radius: 8px;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .card-resumo {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(26,35,126,0.1);
            position: sticky;
            top: 80px;
        }
        .btn-finalizar {
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: background 0.2s;
        }
        .btn-finalizar:hover { background: #283593; }
        .btn-finalizar:disabled { background: #9fa8da; cursor: not-allowed; }
        .qty-input {
            width: 64px;
            text-align: center;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            padding: 4px 8px;
            font-weight: 600;
        }
        .item-linha {
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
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
                        <a class="nav-link active" href="{{ route('cliente.carrinho.index') }}">
                            <i class="bi bi-cart-fill me-1"></i>Carrinho
                            <span class="badge-carrinho">{{ count($carrinho) }}</span>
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

    <main class="container py-4">

        <h5 class="fw-bold mb-4"><i class="bi bi-cart-fill me-2 text-primary"></i>Meu Carrinho</h5>

        {{-- ALERTAS --}}
        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('erro'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('erro') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(count($carrinho) > 0)
            <div class="row g-4">

                {{-- LISTA DE ITENS --}}
                <div class="col-lg-8">

                    @foreach($carrinho as $id => $item)
                        <div class="item-linha">

                            {{-- THUMB --}}
                            @if($item['capa'])
                                <img src="{{ asset('storage/' . $item['capa']) }}"
                                     alt="{{ $item['nome'] }}"
                                     class="produto-thumb">
                            @else
                                <div class="produto-thumb-vazio">
                                    <i class="bi bi-play-circle-fill"></i>
                                </div>
                            @endif

                            {{-- INFOS --}}
                            <div class="flex-grow-1">
                                <a href="{{ route('cliente.produtos.detalhes', $item['slug']) }}"
                                   class="text-decoration-none text-dark fw-semibold">
                                    {{ $item['nome'] }}
                                </a>
                                <div class="text-primary fw-bold mt-1">
                                    R$ {{ number_format($item['preco'], 2, ',', '.') }}
                                </div>
                                <small class="text-muted">Estoque: {{ $item['estoque'] }}</small>
                            </div>

                            {{-- QUANTIDADE --}}
                            <form action="{{ route('cliente.carrinho.atualizar', $id) }}" method="POST" class="d-flex align-items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number"
                                       name="quantidade"
                                       value="{{ $item['quantidade'] }}"
                                       min="1"
                                       max="{{ $item['estoque'] }}"
                                       class="qty-input"
                                       onchange="this.form.submit()">
                            </form>

                            {{-- SUBTOTAL --}}
                            <div class="text-end" style="min-width: 90px;">
                                <div class="fw-bold text-dark">
                                    R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}
                                </div>
                            </div>

                            {{-- REMOVER --}}
                            <form action="{{ route('cliente.carrinho.remover', $id) }}" method="POST"
                                  onsubmit="return confirm('Remover este item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remover">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>

                        </div>
                    @endforeach

                    {{-- LIMPAR CARRINHO --}}
                    <form action="{{ route('cliente.carrinho.limpar') }}" method="POST"
                          onsubmit="return confirm('Deseja esvaziar o carrinho?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-trash me-1"></i>Esvaziar carrinho
                        </button>
                    </form>

                </div>

                {{-- RESUMO DO PEDIDO --}}
                <div class="col-lg-4">
                    <div class="card card-resumo p-4">

                        <h6 class="fw-bold mb-3">Resumo do Pedido</h6>

                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Subtotal ({{ collect($carrinho)->sum('quantidade') }} item{{ collect($carrinho)->sum('quantidade') != 1 ? 's' : '' }})</span>
                            <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold mb-4">
                            <span>Total</span>
                            <span class="text-primary fs-5">R$ {{ number_format($total, 2, ',', '.') }}</span>
                        </div>

                        {{-- Botão finalizar — conectar ao checkout futuramente --}}
                        <button class="btn-finalizar" onclick="alert('Funcionalidade de checkout em breve!')">
                            <i class="bi bi-lock-fill me-2"></i>Finalizar Compra
                        </button>

                        <a href="{{ route('cliente.produtos.listar') }}"
                           class="btn btn-outline-secondary w-100 mt-2">
                            <i class="bi bi-arrow-left me-1"></i>Continuar Comprando
                        </a>

                    </div>
                </div>

            </div>

        @else
            {{-- CARRINHO VAZIO --}}
            <div class="text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted d-block mb-3"></i>
                <h6 class="text-muted mb-3">Seu carrinho está vazio.</h6>
                <a href="{{ route('cliente.produtos.listar') }}" class="btn btn-primary">
                    <i class="bi bi-shop me-1"></i>Ver Cursos
                </a>
            </div>
        @endif

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>