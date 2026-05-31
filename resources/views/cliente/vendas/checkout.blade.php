{{--
    ============================================================
    cliente/vendas/checkout.blade.php
    Escolha de endereço de entrega antes de finalizar a compra
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Finalizar Compra</title>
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

        /* Cards de endereço selecionáveis */
        .card-endereco {
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 16px 20px;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .card-endereco:hover { border-color: #7986cb; background: #f0f2ff; }
        .card-endereco.selecionado { border-color: #1a237e; background: #e8eaf6; }
        .card-endereco .check-icon {
            width: 24px; height: 24px; border-radius: 50%;
            border: 2px solid #9e9e9e;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.2s;
        }
        .card-endereco.selecionado .check-icon {
            background: #1a237e; border-color: #1a237e; color: white;
        }

        /* Card resumo */
        .card-resumo {
            border: none; border-radius: 12px;
            box-shadow: 0 4px 20px rgba(26,35,126,0.1);
            position: sticky; top: 80px;
        }
        .btn-finalizar {
            background: #1a237e; color: white; border: none;
            border-radius: 8px; padding: 13px; font-size: 1rem;
            font-weight: 600; width: 100%; transition: background 0.2s;
        }
        .btn-finalizar:hover { background: #283593; }
        .btn-finalizar:disabled { background: #9fa8da; cursor: not-allowed; }

        .produto-thumb {
            width: 44px; height: 44px;
            object-fit: cover; border-radius: 6px; flex-shrink: 0;
        }
        .produto-thumb-vazio {
            width: 44px; height: 44px; border-radius: 6px;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.1rem; flex-shrink: 0;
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

    <main class="container py-4" style="max-width: 960px;">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('cliente.carrinho.index') }}" class="text-decoration-none">Carrinho</a></li>
                <li class="breadcrumb-item active">Finalizar Compra</li>
            </ol>
        </nav>

        <h5 class="fw-bold mb-4"><i class="bi bi-lock-fill me-2 text-primary"></i>Finalizar Compra</h5>

        {{-- AVISO: cursos já comprados anteriormente --}}
        @if($cursosRepetidos->isNotEmpty())
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Atenção!</strong> Os seguintes cursos já foram comprados por você e não podem ser adquiridos novamente:
                <ul class="mb-1 mt-2">
                    @foreach($cursosRepetidos as $nome)
                        <li>{{ $nome }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('cliente.carrinho.index') }}" class="alert-link">Voltar ao carrinho para removê-los.</a>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('cliente.vendas.finalizar') }}" method="POST" id="formCheckout">
            @csrf

            <div class="row g-4">

                {{-- COLUNA ESQUERDA: endereços --}}
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-semibold border-bottom">
                            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>Endereço de Entrega
                        </div>
                        <div class="card-body d-flex flex-column gap-3">

                            @foreach($enderecos as $endereco)
                                <label class="card-endereco d-flex align-items-start gap-3 mb-0"
                                       for="end_{{ $endereco->id }}"
                                       onclick="selecionarEndereco(this)">

                                    <div class="check-icon mt-1">
                                        <i class="bi bi-check2" style="font-size: 0.8rem;"></i>
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $endereco->descricao }}</div>
                                        <div class="text-muted small mt-1">
                                            {{ $endereco->logradouro }}, {{ $endereco->numero }} — {{ $endereco->bairro }}<br>
                                            {{ $endereco->cidade->nome }} / {{ $endereco->cidade->estado->sigla }}
                                        </div>
                                    </div>

                                    <input type="radio"
                                           name="id_endereco"
                                           id="end_{{ $endereco->id }}"
                                           value="{{ $endereco->id }}"
                                           class="d-none"
                                           {{ old('id_endereco') == $endereco->id ? 'checked' : '' }}>
                                </label>
                            @endforeach

                            <a href="{{ route('cliente.enderecos.create') }}"
                               class="btn btn-sm btn-outline-primary mt-1" style="width: fit-content;">
                                <i class="bi bi-plus-lg me-1"></i>Novo Endereço
                            </a>

                        </div>
                    </div>

                    {{-- ITENS DO PEDIDO (resumo) --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white fw-semibold border-bottom">
                            <i class="bi bi-bag-fill me-2 text-primary"></i>Itens do Pedido
                        </div>
                        <div class="card-body d-flex flex-column gap-3">
                            @foreach($carrinho as $item)
                                <div class="d-flex align-items-center gap-3">
                                    @if($item['capa'])
                                        <img src="{{ asset('storage/' . $item['capa']) }}"
                                             alt="{{ $item['nome'] }}" class="produto-thumb">
                                    @else
                                        <div class="produto-thumb-vazio">
                                            <i class="bi bi-play-circle-fill"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small">{{ $item['nome'] }}</div>
                                        <div class="text-muted" style="font-size: 0.8rem;">
                                            {{ $item['quantidade'] }}x R$ {{ number_format($item['preco'], 2, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="fw-bold small text-primary">
                                        R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- COLUNA DIREITA: resumo e botão --}}
                <div class="col-lg-5">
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

                        <button type="submit" class="btn-finalizar" id="btnFinalizar" disabled>
                            <i class="bi bi-lock-fill me-2"></i>Confirmar Compra
                        </button>

                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 0.78rem;" id="avisoEndereco">
                            <i class="bi bi-info-circle me-1"></i>Selecione um endereço de entrega para continuar.
                        </p>

                        <a href="{{ route('cliente.carrinho.index') }}"
                           class="btn btn-outline-secondary w-100 mt-3">
                            <i class="bi bi-arrow-left me-1"></i>Voltar ao Carrinho
                        </a>

                    </div>
                </div>

            </div>
        </form>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Selecionar visualmente o card de endereço e habilitar o botão
        function selecionarEndereco(label) {
            document.querySelectorAll('.card-endereco').forEach(c => c.classList.remove('selecionado'));
            label.classList.add('selecionado');
            label.querySelector('input[type=radio]').checked = true;

            document.getElementById('btnFinalizar').disabled = false;
            document.getElementById('avisoEndereco').style.display = 'none';
        }

        // Se houver old() selecionado (após erro de validação), marca visualmente
        document.addEventListener('DOMContentLoaded', () => {
            const marcado = document.querySelector('input[type=radio]:checked');
            if (marcado) {
                marcado.closest('.card-endereco')?.classList.add('selecionado');
                document.getElementById('btnFinalizar').disabled = false;
                document.getElementById('avisoEndereco').style.display = 'none';
            }
        });
    </script>
</body>
</html>